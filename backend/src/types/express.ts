import 'express';
import { Utilisateur } from '../interface/utilisateur';

declare global {
    namespace Express {
        interface Request {
            user?: Utilisateur;
        }
    }
}

export { };