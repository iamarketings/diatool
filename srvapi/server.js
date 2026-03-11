// server.js - Main entry point for the Client API
const express = require('express');
const mysql = require('mysql2/promise');
const cors = require('cors');
const dotenv = require('dotenv');

// Load environment variables
dotenv.config();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(express.json());
app.use(cors());

// Database configuration
const dbConfig = {
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'iasoft',
  password: process.env.DB_PASSWORD || 'iasoft',
  database: process.env.DB_NAME || 'iasoft',
  charset: 'utf8'
};

// Create database connection pool
const pool = mysql.createPool(dbConfig);

// Test database connection
async function testConnection() {
  try {
    const connection = await pool.getConnection();
    console.log('Database connection established successfully!');
    connection.release();
  } catch (error) {
    console.error('Error connecting to database:', error);
    process.exit(1);
  }
}

testConnection();

// Constants from PHP file
const tbl_contact = "clienteda"; // Using the value from the PHP file

// Routes

// Get client by ID
app.get('/api/clients/:id', async (req, res) => {
  try {
    const [rows] = await pool.query(`SELECT * FROM ${tbl_contact} WHERE id = ?`, [req.params.id]);
    
    if (rows.length === 0) {
      return res.status(404).json({ message: 'Client not found' });
    }
    
    res.json(rows[0]);
  } catch (error) {
    console.error('Error fetching client by ID:', error);
    res.status(500).json({ message: 'Server error', error: error.message });
  }
});

// Search clients by name (similar to re_chercher.php)
app.get('/api/clients/search/name', async (req, res) => {
  try {
    const searchTerm = req.query.name;
    
    if (!searchTerm) {
      return res.status(400).json({ message: 'Search term is required' });
    }
    
    const [rows] = await pool.query(
      `SELECT * FROM ${tbl_contact} WHERE nomprenom LIKE ? ORDER BY nomprenom ASC LIMIT 50`, 
      [`%${searchTerm}%`]
    );
    
    res.json(rows);
  } catch (error) {
    console.error('Error searching clients by name:', error);
    res.status(500).json({ message: 'Server error', error: error.message });
  }
});

// Get clients with status = 6 (similar to the PHP page)
app.get('/api/clients', async (req, res) => {
  try {
    const page = parseInt(req.query.page) || 1;
    const limit = parseInt(req.query.limit) || 50;
    const offset = (page - 1) * limit;
    
    // Get total count first
    const [countResult] = await pool.query(`SELECT COUNT(*) as total FROM ${tbl_contact} WHERE statut='6'`);
    const total = countResult[0].total;
    
    // Get data with pagination
    const [rows] = await pool.query(
      `SELECT * FROM ${tbl_contact} WHERE statut='6' ORDER BY nomprenom ASC LIMIT ? OFFSET ?`, 
      [limit, offset]
    );
    
    res.json({
      total,
      page,
      limit,
      totalPages: Math.ceil(total / limit),
      data: rows
    });
  } catch (error) {
    console.error('Error fetching clients:', error);
    res.status(500).json({ message: 'Server error', error: error.message });
  }
});

// Start server
app.listen(PORT, () => {
  console.log(`Server is running on port ${PORT}`);
});