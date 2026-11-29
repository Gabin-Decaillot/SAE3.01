import { Router } from 'express';
import { DroneController } from '../controller/droneController';
import { AuthMiddleware } from '../middleware/authMiddleware';

const router = Router();
router.use(AuthMiddleware.isAuth, AuthMiddleware.autoriseRoles("admin"));

// get ALL
router.get("/", DroneController.all);

// get ID
router.get("/:id", DroneController.getById);

// post CREATE
router.post("/new", DroneController.create);

// put ID
router.put("/update/:id", DroneController.update);

// delete ID
router.delete("/delete/:id", DroneController.delete);

export default router;