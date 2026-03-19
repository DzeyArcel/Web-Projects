<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Simple CRUD Application</h2>
        
        <div class="row mt-5">
            <!-- Add New User -->
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Add New User</h5>
                        <p class="card-text">Create a new user in the database.</p>
                        <a href="create.php" class="btn btn-primary">Create</a>
                    </div>
                </div>
            </div>

            <!-- View Users -->
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">View Users</h5>
                        <p class="card-text">See the list of users and perform actions.</p>
                        <a href="read.php" class="btn btn-success">View Users</a>
                    </div>
                </div>
            </div>

            <!-- Update User (Handled via View Users) -->
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Update User</h5>
                        <p class="card-text">Update users through the View Users page.</p>
                        <a href="read.php" class="btn btn-warning">Update User</a>
                    </div>
                </div>
            </div>

            <!-- Delete User (Handled via View Users) -->
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Delete User</h5>
                        <p class="card-text">Delete users through the View Users page.</p>
                        <a href="read.php" class="btn btn-danger">Delete User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
