var mongoose = require('mongoose');

// Middleware to require authentication
function requireAuth(req, res, next) {
  if (!req.session || !req.session.user) {
    return res.redirect('/users/login');
  }
  next();
}

// Middleware to check if user is manager of a project
async function requireManager(req, res, next) {
  try {
    if (!req.session || !req.session.user) {
      return res.redirect('/users/login');
    }
    
    var project = await mongoose.model('Project').findById(req.id || req.params.id);
    if (!project) {
      return res.status(404).send('Project not found');
    }
    
    // Check if user is the manager
    if (project.manager && project.manager.toString() !== req.session.user._id.toString()) {
      return res.status(403).send('You are not authorized to perform this action');
    }
    
    req.project = project;
    next();
  } catch (err) {
    next(err);
  }
}

// Middleware to check if user is member or manager
async function requireMemberOrManager(req, res, next) {
  try {
    if (!req.session || !req.session.user) {
      return res.redirect('/users/login');
    }
    
    var project = await mongoose.model('Project').findById(req.id || req.params.id).populate('teamMembers manager');
    if (!project) {
      return res.status(404).send('Project not found');
    }
    
    var userId = req.session.user._id.toString();
    var managerId = project.manager ? (project.manager._id ? project.manager._id.toString() : project.manager.toString()) : null;
    var isManager = managerId === userId;
    var isMember = project.teamMembers && project.teamMembers.length > 0 && project.teamMembers.some(function(member) {
      var memberId = member._id ? member._id.toString() : member.toString();
      return memberId === userId;
    });
    
    if (!isManager && !isMember) {
      return res.status(403).send('You are not authorized to view this project');
    }
    
    req.project = project;
    req.isManager = isManager;
    req.isMember = isMember;
    next();
  } catch (err) {
    next(err);
  }
}

module.exports = {
  requireAuth: requireAuth,
  requireManager: requireManager,
  requireMemberOrManager: requireMemberOrManager
};
