var mongoose = require('mongoose');
mongoose.connect('mongodb://localhost/projects');

// Require models
require('./users');
require('./projects');
