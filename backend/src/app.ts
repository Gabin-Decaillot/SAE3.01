import express, { type Express } from 'express';
import userRoutes from "./routes/utilisateur.js"; 
import authRoutes from './routes/auth.js';

const app: Express = express();

app.use(express.json());

app.use((req, res, next) => {
    console.log('Method:', req.method);
    console.log('Content-Type:', req.headers['content-type']);
    console.log('Body:', req.body);
    next();
  });

app.use("/users", userRoutes);
app.use("/auth", authRoutes);

app.listen(process.env.PORT, (call) => {
    console.log(call);
});

console.log(`API ON, port = ${process.env.PORT}`)

export default app;