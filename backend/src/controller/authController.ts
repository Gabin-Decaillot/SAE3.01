import { Request, Response } from 'express';
import bcrypt from 'bcrypt';
import jwt from 'jsonwebtoken';
import { UtilisateurDAO } from '../dao/utilisateurDAO';
import { PasswordValidator } from '../validator/passwordValidator';


export class AuthController {
    public static async register(req: Request, res: Response) {
        console.log("REGISTER");
        
        const { nom, prenom, email, login, password, password_verify } = req.body;

        if (nom.length === 0
            || prenom.length === 0
            || email.length === 0
            || login.length === 0
            || password.length === 0
            ) {
                res.status(422).json({ error: "Veuillez saisir tous les champs." });
                return;
            }
        else if (!PasswordValidator.validate(password as string)) {
            res.status(401).json({ error: "Le mot de passe doit contenir au moins 8 caractères et 1 chiffre." });
            return;
        }

        else if (password !== password_verify) {
            res.status(401).json({ error: "Les mots de passe sont différents." });
            return;
        }

        const userTest = await UtilisateurDAO.getByLogin(login);

        console.log(userTest);
        
        if (userTest) {
            res.status(409).json({ error: "Identifiant déjà utilisé." });
            return;
        }

        const saltRounds = 10;
        const password_hash = await bcrypt.hash(password, saltRounds);
        const user = await UtilisateurDAO.create(nom, prenom, email, login, password_hash);

        if (user) {
            const token = jwt.sign({ id: user.id_utilisateur }, process.env.JWT_SECRET!, {
                expiresIn: "1h"
            });
    
            res.json({ token: token, utilisateur: user });
        }
        else {
            res.status(500).json({ error: "Erreur dans le traitement des données." });
            return;
        }
    }

    public static async login(req: Request, res: Response) {
        console.log("Body = ", req.params);
        
        const login: string = req.body.login as string;
        const password: string = req.body.password as string;

        console.log(login, password);
        

        if (!login  || !password) {
            return res.status(400).json({ error: "Login et mot de passe requis" });
        }

        const utilisateur = await UtilisateurDAO.getByLogin(login);
        if (!utilisateur)
            return res.status(401).json({ error: "Identifiants invalides." });

        const match = await bcrypt.compare(password, utilisateur.password_hash);
        if (!match)
            return res.status(401).json({ error: "Identifiants invalides." });

        const token = jwt.sign({ id: utilisateur.id_utilisateur }, process.env.JWT_SECRET!, {
            expiresIn: "1h"
        });

        res.json({token: token, utilisateur: utilisateur});
    }
}