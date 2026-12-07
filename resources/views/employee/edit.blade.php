
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    @vite('resources/sass/app.scss')
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-primary">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">
                <i class="bi-hexagon-fill me-2"></i> Data Master
            </a>
            <div class="navbar-nav">
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                <a href="{{ route('employees.index') }}" class="nav-link active">Employee List</a>
            </div>
            <a href="{{ route('profile') }}" class="btn btn-outline-light">
                <i class="bi-person-circle me-1"></i> My Profile
            </a>
        </div>
    </nav>

    <div class="container-sm mt-5">
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 col-xl-6 border">
                <h4 class="mb-3 text-center">{{ $pageTitle }}</h4>
                <hr>

                <form action="{{ route('employees.update', ['employee' => $employee->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="firstName" class="form-control"
                            value="{{ old('firstName', $employee->firstname) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="lastName" class="form-control"
                            value="{{ old('lastName', $employee->lastname) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control"
                            value="{{ old('email', $employee->email) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="text" name="age" class="form-control"
                            value="{{ old('age', $employee->age) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position" class="form-select">
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->code . ' - ' . $position->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
    <label for="cv" class="form-label">Curriculum Vitae (CV)</label>

    @if ($employee->original_filename)
        <p>Current CV: {{ $employee->original_filename }}</p>
    @else
        <p>Tidak ada CV</p>
    @endif

    <input type="file" name="cv" id="cv" class="form-control" accept=".pdf">
</div>
                    <hr>

                    <div class="row">
                        <div class="col-md-6 d-grid">
                            <a href="{{ route('employees.index') }}"
                                class="btn btn-outline-dark btn-lg mt-3">
                                Cancel
                            </a>
                        </div>
                        <div class="col-md-6 d-grid">
                            <button type="submit" class="btn btn-dark btn-lg mt-3">
                                <i class="bi-check-circle me-2"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @vite('resources/js/app.js')
</body>
</html>
