<!DOCTYPE html>
<html>

<head>
    <title>Add Teacher</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">My School</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/practicproject/students/index">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/practicproject/teachers/index">Teachers</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4>Add New Teacher</h4>
            </div>

            <div class="card-body">

                <form method="POST" action="/practicproject/teachers/store">

                    <div class="mb-3">
                        <label class="form-label">Teacher Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" placeholder="Enter age"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subjects</label>
                        <input type="text" name="subjects" class="form-control" placeholder="Enter subjects"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter address"
                            required>
                    </div>

                    <button type="submit" class="btn btn-success">Save</button>
                    <a href="/practicproject/teachers" class="btn btn-secondary">Back</a>

                </form>

            </div>
        </div>

    </div>

</body>

</html>