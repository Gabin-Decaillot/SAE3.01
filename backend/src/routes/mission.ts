import { Router, Request, Response } from 'express';
import { MissionController } from "../controller/missionController";
import { AuthMiddleware } from '../middleware/authMiddleware';

const router = Router();

// GET
router.get("/", AuthMiddleware.isAuth, MissionController.all);

// POST new
router.post("/new", MissionController.create);

// PUT update
router.put("/update/:id", MissionController.update);

// POST login
router.post("/:id/mesures", MissionController.enregistrerMesure);

// GET id
router.get("/:id", AuthMiddleware.isAuth, MissionController.getById);

// DELETE
router.delete("/delete/:id", AuthMiddleware.isAuth, AuthMiddleware.autoriseRoles("admin"), MissionController.delete);

export default router;