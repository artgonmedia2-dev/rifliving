import express from 'express';
import cors from 'cors';
import dotenv from 'dotenv';
import { AdminJS } from 'adminjs';
import AdminJSExpress from '@adminjs/express';
import { Database, Resource } from '@adminjs/prisma';
import { PrismaClient } from '@prisma/client';
import bcrypt from 'bcryptjs';
import jwt from 'jsonwebtoken';

console.log('All modules loaded successfully');
