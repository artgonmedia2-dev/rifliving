import { Router } from 'express';
import * as authController from '../controllers/authController.js';
import * as listingController from '../controllers/listingController.js';
import * as bookingController from '../controllers/bookingController.js';
import { authMiddleware } from '../middleware/auth.js';

const router = Router();

// Public Routes
router.post('/auth/register', authController.register);
router.post('/auth/login', authController.login);
router.get('/listings', listingController.index);
router.get('/listings/:id', listingController.show);

// Protected Routes
router.use(authMiddleware);

router.get('/user', authController.getCurrentUser);
router.post('/auth/logout', authController.logout);

router.post('/listings', listingController.store);
router.put('/listings/:id', listingController.update);
router.delete('/listings/:id', listingController.destroy);

router.post('/bookings', bookingController.store);
router.get('/my-bookings', bookingController.myBookings);

export default router;
