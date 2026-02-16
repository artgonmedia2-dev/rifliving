import express from 'express';
import cors from 'cors';
import dotenv from 'dotenv';
import apiRoutes from './routes/api.js';
import { setupAdmin } from './admin/adminConfig.js';

dotenv.config();

const app = express();
const PORT = process.env.PORT || 3000;

app.use(cors());
app.use(express.json());

// API Routes
app.use('/api', apiRoutes);

// Admin Dashboard
setupAdmin(app);

app.get('/', (req: express.Request, res: express.Response) => {
    res.send('Rifliving Node.js API is running');
});

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
