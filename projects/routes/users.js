var express = require('express');
var router = express.Router();
var mongoose = require('mongoose');
var bodyParser = require('body-parser');

router.use(bodyParser.urlencoded({ extended: true }));

// GET register page
router.get('/register', function(req, res) {
  if (req.session && req.session.user) {
    return res.redirect('/projects');
  }
  res.render('auth/register', { title: 'Register', error: null });
});

// POST register
router.post('/register', async function(req, res) {
  try {
    var username = req.body.username;
    var email = req.body.email;
    var password = req.body.password;
    var confirmPassword = req.body.confirmPassword;
    
    // Validation
    if (!username || !email || !password) {
      return res.render('auth/register', {
        title: 'Register',
        error: 'All fields are required'
      });
    }
    
    if (password !== confirmPassword) {
      return res.render('auth/register', {
        title: 'Register',
        error: 'Passwords do not match'
      });
    }
    
    if (password.length < 6) {
      return res.render('auth/register', {
        title: 'Register',
        error: 'Password must be at least 6 characters long'
      });
    }
    
    // Check if user already exists
    var existingUser = await mongoose.model('User').findOne({
      $or: [
        { username: username },
        { email: email }
      ]
    });
    
    if (existingUser) {
      return res.render('auth/register', {
        title: 'Register',
        error: 'Username or email already exists'
      });
    }
    
    // Create new user
    var newUser = await mongoose.model('User').create({
      username: username,
      email: email,
      password: password
    });
    
    // Set session
    req.session.user = {
      _id: newUser._id,
      username: newUser.username,
      email: newUser.email
    };
    
    res.redirect('/projects');
  } catch (err) {
    res.render('auth/register', {
      title: 'Register',
      error: 'Error creating account: ' + err.message
    });
  }
});

// GET login page
router.get('/login', function(req, res) {
  if (req.session && req.session.user) {
    return res.redirect('/projects');
  }
  res.render('auth/login', { title: 'Login', error: null });
});

// POST login
router.post('/login', async function(req, res) {
  try {
    var username = req.body.username;
    var password = req.body.password;
    
    if (!username || !password) {
      return res.render('auth/login', {
        title: 'Login',
        error: 'Username and password are required'
      });
    }
    
    // Find user
    var user = await mongoose.model('User').findOne({ username: username });
    
    if (!user) {
      return res.render('auth/login', {
        title: 'Login',
        error: 'Invalid username or password'
      });
    }
    
    // Check password
    var isMatch = await user.comparePassword(password);
    
    if (!isMatch) {
      return res.render('auth/login', {
        title: 'Login',
        error: 'Invalid username or password'
      });
    }
    
    // Set session
    req.session.user = {
      _id: user._id,
      username: user.username,
      email: user.email
    };
    
    res.redirect('/projects');
  } catch (err) {
    res.render('auth/login', {
      title: 'Login',
      error: 'Error logging in: ' + err.message
    });
  }
});

// POST logout
router.post('/logout', function(req, res) {
  req.session.destroy(function(err) {
    if (err) {
      console.log('Error destroying session:', err);
    }
    res.redirect('/');
  });
});

module.exports = router;
