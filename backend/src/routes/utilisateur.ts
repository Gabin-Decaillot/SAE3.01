import { Router, Request, Response } from 'express';
import { UtilisateurController } from '../controller/utilisateurController';

const router = Router();

// GET test
router.get("/:id", UtilisateurController.getById);

export default router;