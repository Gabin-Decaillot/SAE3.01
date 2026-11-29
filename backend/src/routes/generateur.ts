import { Router } from 'express';
import { GenerateurController } from '../controller/generateurController';

const router = Router();

// POST login
router.post("/login", GenerateurController.login);

export default router;