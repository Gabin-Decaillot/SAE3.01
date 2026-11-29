import { Router, Request, Response } from 'express';
import { UtilisateurController } from '../controller/utilisateurController';
import { AuthMiddleware } from '../middleware/authMiddleware';

const router = Router();
router.use(AuthMiddleware.isAuth, AuthMiddleware.autoriseRoles("admin"));

// GET all
router.get("/", UtilisateurController.all);

// GET id
router.get("/:id", UtilisateurController.getById);

router.delete("/:id", UtilisateurController.delete);

export default router;