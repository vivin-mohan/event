const express = require('express');
const mongoose = require('mongoose');
const path = require('path');
const port = 3019;

const app = express();

// Middleware
app.use(express.static(__dirname));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// MongoDB Connection
mongoose.connect('mongodb://127.0.0.1:27017/mydatabase');
const db = mongoose.connection;
db.once('open', () => {
    console.log('✅ Connected to MongoDB');
});
db.on('error', console.error.bind(console, '❌ MongoDB connection error:'));

// Schema and Model
const userschema = new mongoose.Schema({
    department: String,
    username: String,
    password: String,
});
const Users = mongoose.model("data", userschema);

// Routes
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'admin.html'));
});

app.post('/post', async (req, res) => {
    const { department, username, password } = req.body;

    try {
        const user = new Users({ department, username, password });
        await user.save();
        console.log('✅ User saved:', user);
        res.send(`
            <h2>Login saved to database successfully!</h2>
            <a href="/">Go Back</a>
        `);
    } catch (error) {
        console.error('❌ Error saving user:', error);
        res.status(500).send('Failed to save data');
    }
});

app.listen(port, () => {
    console.log(`🚀 Server running at http://localhost:${port}`);
});
