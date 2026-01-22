var express = require('express'),
    router = express.Router(),
    mongoose = require('mongoose'), // mongo connection
    bodyParser = require('body-parser'), // parses information from POST
    methodOverride = require('method-override'); // used to manipulate POST
var auth = require('../middleware/auth');

// Any requests to this controller must pass through this 'use' function
// Copy and pasted from method-override
router.use(bodyParser.urlencoded({ extended: true }))
router.use(methodOverride(function(req, res){
    if (req.body && typeof req.body === 'object' && '_method' in req.body) {
        // look in urlencoded POST bodies and delete it
        var method = req.body._method
        delete req.body._method
        return method
    }
}));

// GET my projects (where user is manager)
router.get('/my-projects', auth.requireAuth, async function(req, res, next) {
    try {
        var projects = await mongoose.model('Project').find({
            manager: req.session.user._id,
            archived: false
        }).populate('teamMembers').sort({ startDate: -1 });
        res.render('projects/my-projects', {
            title: 'My Projects',
            projects: projects
        });
    } catch (err) {
        next(err);
    }
});

// GET my team projects (where user is member)
router.get('/my-team-projects', auth.requireAuth, async function(req, res, next) {
    try {
        var projects = await mongoose.model('Project').find({
            teamMembers: req.session.user._id,
            archived: false
        }).populate('teamMembers manager').sort({ startDate: -1 });
        res.render('projects/my-team-projects', {
            title: 'My Team Projects',
            projects: projects
        });
    } catch (err) {
        next(err);
    }
});

// GET archive
router.get('/archive', auth.requireAuth, async function(req, res, next) {
    try {
        var userId = req.session.user._id;
        var projects = await mongoose.model('Project').find({
            archived: true,
            $or: [
                { manager: userId },
                { teamMembers: userId }
            ]
        }).populate('teamMembers manager').sort({ startDate: -1 });
        res.render('projects/archive', {
            title: 'Archive',
            projects: projects
        });
    } catch (err) {
        next(err);
    }
});

// Build the REST operations at the base for projects
// This will be accessible from http://127.0.0.1:3000/projects if the default route for / is left unchanged
router.route('/')
    // GET all projects
    .get(auth.requireAuth, async function(req, res, next) {
        try {
            // retrieve all projects from MongoDB using promises
            var projects = await mongoose.model('Project').find({ archived: false }).populate('teamMembers manager');
            res.format({
                // HTML response will render the index.jade file in the views/projects folder.
                // We are also setting "projects" to be an accessible variable in our jade view
                html: function(){
                    res.render('projects/index', {
                        title: 'All Projects',
                        "projects" : projects
                    });
                },
                // JSON response will show all projects in JSON format
                json: function(){
                    res.json(projects);
                }
            });
        } catch (err) {
            next(err);
        }
    })
    // POST a new project
    .post(auth.requireAuth, async function(req, res) {
        try {
            var project = req.body;
            
            // Validate all required fields
            if (!project.name || project.name.trim() === '') {
                return res.status(400).send('Project name is required.');
            }
            if (!project.description || project.description.trim() === '') {
                return res.status(400).send('Description is required.');
            }
            if (!project.price || project.price === '') {
                return res.status(400).send('Price is required.');
            }
            if (!project.startDate) {
                return res.status(400).send('Start date is required.');
            }
            if (!project.endDate) {
                return res.status(400).send('End date is required.');
            }
            
            // Set manager to current user
            project.manager = req.session.user._id;
            
            // Handle teamMembers array - now they are User IDs
            var teamMembers = [];
            
            // Method 1: Check if teamMembers exists as an array (most common case)
            if (project.teamMembers) {
                if (Array.isArray(project.teamMembers)) {
                    teamMembers = project.teamMembers;
                } else if (typeof project.teamMembers === 'object' && project.teamMembers !== null) {
                    // Convert object to array
                    var keys = Object.keys(project.teamMembers).filter(function(k) {
                        return !isNaN(k);
                    }).sort(function(a, b) {
                        return parseInt(a) - parseInt(b);
                    });
                    teamMembers = keys.map(function(key) {
                        return project.teamMembers[key];
                    });
                } else {
                    // If it's a single value, convert to array
                    teamMembers = [project.teamMembers];
                }
            }
            
            // Method 2: Check for 'teamMembers[]' key
            if (project['teamMembers[]']) {
                if (Array.isArray(project['teamMembers[]'])) {
                    teamMembers = teamMembers.concat(project['teamMembers[]']);
                } else {
                    teamMembers.push(project['teamMembers[]']);
                }
            }
            
            // Method 3: Manually extract all keys that match teamMembers pattern
            Object.keys(project).forEach(function(key) {
                if (key.startsWith('teamMembers[') && key.endsWith(']')) {
                    var index = key.match(/\[(\d+)\]/);
                    if (index) {
                        var idx = parseInt(index[1]);
                        if (project[key] && String(project[key]).trim() !== '') {
                            while (teamMembers.length <= idx) {
                                teamMembers.push(undefined);
                            }
                            teamMembers[idx] = project[key];
                        }
                    }
                }
            });
            
            // Filter out empty values and ensure they are valid ObjectIds
            teamMembers = teamMembers.filter(function(member) {
                return member !== undefined && member !== null && String(member).trim() !== '';
            }).map(function(member) {
                return new mongoose.Types.ObjectId(member);
            });
            
            project.teamMembers = teamMembers;
            
            // Validate at least 1 team member
            if (project.teamMembers.length === 0) {
                return res.status(400).send('At least one team member is required.');
            }
            
            // call the create function for our database using promises
            var createdProject = await mongoose.model('Project').create(project);
            res.format({
                // HTML response will redirect back to the home page
                html: function(){
                    res.location("projects");
                    res.redirect("/projects");
                },
                // JSON response will show the newly created project
                json: function(){
                    res.json(createdProject);
                }
            });
        } catch (err) {
            res.send({ msg: 'error: ' + err });
        }
    });

/* GET New Project page. */
router.get('/new', auth.requireAuth, async function(req, res, next) {
    try {
        // Get all users for team member selection
        var users = await mongoose.model('User').find({}).select('username email');
        res.render('projects/new', { 
            title: 'Add New Project',
            users: users
        });
    } catch (err) {
        next(err);
    }
});

// Route middleware to validate :id
router.param('id', async function(req, res, next, id) {
    try {
        // find the ID in the Database using promises
        var project = await mongoose.model('Project').findById(id);
        if (!project) {
            var err = new Error('Not Found');
            err.status = 404;
            next(err);
        } else {
            // save the new item in the req
            req.id = id;
            next(); 
        }
    } catch (err) {
        next(err);
    }
});

// PUT route to archive/unarchive project
router.put('/:id/archive', auth.requireManager, async function(req, res, next) {
    try {
        var project = req.project;
        project.archived = !project.archived;
        await project.save();
        res.redirect('/projects/' + req.id);
    } catch (err) {
        next(err);
    }
});

// POST route to add team member to project (must be before /:id route)
router.post('/:id/team', auth.requireManager, async function(req, res, next) {
    try {
        var project = req.project;
        var teamMemberId = req.body.teamMemberId;
        if (teamMemberId && mongoose.Types.ObjectId.isValid(teamMemberId)) {
            if (!project.teamMembers) {
                project.teamMembers = [];
            }
            // Check if member already exists
            var memberExists = project.teamMembers.some(function(memberId) {
                return memberId.toString() === teamMemberId;
            });
            if (!memberExists) {
                project.teamMembers.push(new mongoose.Types.ObjectId(teamMemberId));
                await project.save();
            }
        }
        res.redirect("/projects/" + req.id);
    } catch (err) {
        res.send("There was a problem adding team member: " + err);
    }
});

router.route('/:id')
    .get(auth.requireMemberOrManager, async function(req, res, next) {
        try {
            var project = req.project;
            var projectStartDate = project.startDate ? project.startDate.toISOString().substring(0, project.startDate.toISOString().indexOf('T')) : '';
            var projectEndDate = project.endDate ? project.endDate.toISOString().substring(0, project.endDate.toISOString().indexOf('T')) : '';
            res.format({
                html: function(){
                    res.render('projects/show', {
                        "projectStartDate" : projectStartDate,
                        "projectEndDate" : projectEndDate,
                        "project" : project,
                        "isManager" : req.isManager,
                        "isMember" : req.isMember
                    });
                },
                json: function(){
                    res.json(project);
                }
            });
        } catch (err) {
            next(err);
        }
    });

router.route('/:id/edit')
    .get(auth.requireMemberOrManager, async function(req, res, next) {
        try {
            var project = req.project;
            var projectStartDate = project.startDate ? project.startDate.toISOString().substring(0, project.startDate.toISOString().indexOf('T')) : '';
            var projectEndDate = project.endDate ? project.endDate.toISOString().substring(0, project.endDate.toISOString().indexOf('T')) : '';
            
            // Get all users for team member selection (only if manager)
            var users = null;
            if (req.isManager) {
                users = await mongoose.model('User').find({}).select('username email');
            }
            
            res.format({
                html: function(){
                    res.render('projects/edit', {
                        title: 'Edit Project',
                        "projectStartDate" : projectStartDate,
                        "projectEndDate" : projectEndDate,
                        "project" : project,
                        "isManager" : req.isManager,
                        "isMember" : req.isMember,
                        "users" : users
                    });
                },
                json: function(){
                    res.json(project);
                }
            });
        } catch (err) {
            next(err);
        }
    })
    .put(auth.requireMemberOrManager, async function(req, res, next) {
		try {
			var project = req.project;
			var updateData = {};
			
			// If user is only a member (not manager), they can only update completedTasks
			if (req.isMember && !req.isManager) {
				updateData.completedTasks = req.body.completedTasks;
			} else {
				// Manager can update everything
				updateData = req.body;
				
				// Handle teamMembers array - now they are User IDs
				var teamMembers = [];
				
				// Method 1: Check if teamMembers exists as an array
				if (updateData.teamMembers) {
					if (Array.isArray(updateData.teamMembers)) {
						teamMembers = updateData.teamMembers;
					} else if (typeof updateData.teamMembers === 'object' && updateData.teamMembers !== null) {
						var keys = Object.keys(updateData.teamMembers).filter(function(k) {
							return !isNaN(k);
						}).sort(function(a, b) {
							return parseInt(a) - parseInt(b);
						});
						teamMembers = keys.map(function(key) {
							return updateData.teamMembers[key];
						});
					} else {
						teamMembers = [updateData.teamMembers];
					}
				}
				
				// Method 2: Check for 'teamMembers[]' key
				if (updateData['teamMembers[]']) {
					if (Array.isArray(updateData['teamMembers[]'])) {
						teamMembers = teamMembers.concat(updateData['teamMembers[]']);
					} else {
						teamMembers.push(updateData['teamMembers[]']);
					}
				}
				
				// Method 3: Manually extract all keys that match teamMembers pattern
				Object.keys(updateData).forEach(function(key) {
					if (key.startsWith('teamMembers[') && key.endsWith(']')) {
						var index = key.match(/\[(\d+)\]/);
						if (index) {
							var idx = parseInt(index[1]);
							if (updateData[key] && String(updateData[key]).trim() !== '') {
								while (teamMembers.length <= idx) {
									teamMembers.push(undefined);
								}
								teamMembers[idx] = updateData[key];
							}
						}
					}
				});
				
				// Filter out empty values and ensure they are valid ObjectIds
				teamMembers = teamMembers.filter(function(member) {
					return member !== undefined && member !== null && String(member).trim() !== '';
				}).map(function(member) {
					return new mongoose.Types.ObjectId(member);
				});
				
				updateData.teamMembers = teamMembers;
			}
			
			var updatedProject = await mongoose.model('Project').findByIdAndUpdate(req.id, updateData, { new: true });
			res.format({
				html: function(){
					res.redirect("/projects/" + updatedProject._id);
				},
				json: function(){
					res.json(updatedProject);
				}
			});
		} catch (err) {
			res.send("There was a problem updating the information to the database: " + err);
		}
	})
    .delete(auth.requireManager, async function (req, res) {
		try {
			var deletedProject = await mongoose.model('Project').findOneAndDelete({ _id: req.id });
			if (!deletedProject) {
				return res.status(404).send({ message: 'Project not found' });
			}
			console.log('DELETE removing ID: ' + deletedProject._id);
			res.format({
				html: function () {
					res.redirect("/projects");
				},
				json: function () {
					res.json({ message: 'deleted', item: deletedProject });
				}
			});
		} catch (err) {
			res.status(500).send("Error deleting project: " + err);
		}
	});

module.exports = router;
