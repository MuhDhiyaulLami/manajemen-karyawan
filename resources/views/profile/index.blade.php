<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .profile-photo-wrapper {
            position: relative;
            display: inline-block;
        }
        .profile-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #0d6efd;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .profile-photo-placeholder {
            width: 150px;
            height: 150px;
            background: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            cursor: pointer;
        }
        .profile-photo-wrapper:hover .photo-overlay {
            opacity: 1;
        }
        .photo-upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #0d6efd;
            border: 3px solid white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .photo-upload-btn:hover {
            background: #0b5ed7;
            transform: scale(1.1);
        }
        #photoInput {
            display: none;
        }
        .photo-actions {
            margin-top: 15px;
        }
        .loading-spinner {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .loading-spinner.active {
            display: flex;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-building"></i> Sistem Karyawan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Profile Card -->
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-person-badge"></i> Profil Saya
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Profile Picture -->
                            <div class="col-md-4 text-center mb-4">
                                <form id="photoForm" action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="profile-photo-wrapper">
                                        @if(Auth::user()->profile_photo)
                                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                                 alt="Profile Photo" 
                                                 class="profile-photo"
                                                 id="profileImage">
                                            <div class="photo-overlay" onclick="document.getElementById('photoInput').click()">
                                                <i class="bi bi-camera-fill text-white" style="font-size: 2rem;"></i>
                                            </div>
                                        @else
                                            <div class="profile-photo-placeholder" id="profilePlaceholder">
                                                <i class="bi bi-person-fill text-white" style="font-size: 5rem;"></i>
                                            </div>
                                            <div class="photo-overlay" onclick="document.getElementById('photoInput').click()">
                                                <i class="bi bi-camera-fill text-white" style="font-size: 2rem;"></i>
                                            </div>
                                        @endif
                                        
                                        <label for="photoInput" class="photo-upload-btn" title="Ubah foto profil">
                                            <i class="bi bi-camera-fill text-white"></i>
                                        </label>
                                        <input type="file" 
                                               id="photoInput" 
                                               name="profile_photo" 
                                               accept="image/*"
                                               onchange="handlePhotoChange(event)">
                                    </div>
                                </form>

                                <div class="photo-actions">
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="document.getElementById('photoInput').click()">
                                        <i class="bi bi-upload"></i> Upload Foto
                                    </button>
                                    
                                    @if(Auth::user()->profile_photo)
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="confirmDelete()">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                        
                                        <form id="deletePhotoForm" 
                                              action="{{ route('profile.delete.photo') }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                </div>

                                <h5 class="mt-3">{{ Auth::user()->name }}</h5>
                                <span class="badge bg-{{ Auth::user()->role == 'admin' ? 'danger' : 'primary' }}">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </div>

                            <!-- Profile Information -->
                            <div class="col-md-8">
                                <h5 class="mb-3">Informasi Pribadi</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><i class="bi bi-person-circle"></i> <strong>Nama</strong></td>
                                        <td>: {{ Auth::user()->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-envelope"></i> <strong>Email</strong></td>
                                        <td>: {{ Auth::user()->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-calendar-check"></i> <strong>Tanggal Masuk</strong></td>
                                        <td>: {{ \Carbon\Carbon::parse(Auth::user()->tanggal_masuk)->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-cash-stack"></i> <strong>Gaji</strong></td>
                                        <td>: Rp {{ number_format(Auth::user()->gaji, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-geo-alt"></i> <strong>Alamat</strong></td>
                                        <td>: {{ Auth::user()->alamat ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-shield-check"></i> <strong>Role</strong></td>
                                        <td>: {{ ucfirst(Auth::user()->role) }}</td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-clock-history"></i> <strong>Bergabung Sejak</strong></td>
                                        <td>: {{ \Carbon\Carbon::parse(Auth::user()->created_at)->diffForHumans() }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Handle photo change with validation
        function handlePhotoChange(event) {
            const file = event.target.files[0];
            
            if (!file) return;

            // Validate file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Tidak Valid',
                    text: 'Hanya file JPEG, PNG, JPG, dan GIF yang diperbolehkan!',
                    confirmButtonColor: '#0d6efd'
                });
                event.target.value = '';
                return;
            }

            // Validate file size (max 2MB)
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran Terlalu Besar',
                    text: 'Ukuran file maksimal 2MB!',
                    confirmButtonColor: '#0d6efd'
                });
                event.target.value = '';
                return;
            }

            // Preview and confirm
            const reader = new FileReader();
            reader.onload = function(e) {
                Swal.fire({
                    title: 'Konfirmasi Upload',
                    text: 'Apakah Anda yakin ingin mengubah foto profil?',
                    imageUrl: e.target.result,
                    imageWidth: 200,
                    imageHeight: 200,
                    imageAlt: 'Preview Photo',
                    showCancelButton: true,
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Upload!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show preview
                        previewPhoto(e.target.result);
                        
                        // Show loading and submit
                        showLoading();
                        document.getElementById('photoForm').submit();
                    } else {
                        event.target.value = '';
                    }
                });
            };
            reader.readAsDataURL(file);
        }

        // Preview photo before upload
        function previewPhoto(imageSrc) {
            const profileImage = document.getElementById('profileImage');
            const profilePlaceholder = document.getElementById('profilePlaceholder');
            
            if (profileImage) {
                profileImage.src = imageSrc;
            } else if (profilePlaceholder) {
                const wrapper = profilePlaceholder.parentElement;
                profilePlaceholder.remove();
                
                const img = document.createElement('img');
                img.src = imageSrc;
                img.alt = 'Profile Photo';
                img.className = 'profile-photo';
                img.id = 'profileImage';
                
                const overlay = wrapper.querySelector('.photo-overlay');
                wrapper.insertBefore(img, overlay);
            }
        }

        // Show loading spinner
        function showLoading() {
            document.getElementById('loadingSpinner').classList.add('active');
        }

        // Confirm delete photo
        function confirmDelete() {
            Swal.fire({
                title: 'Hapus Foto Profil?',
                text: "Foto profil Anda akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    document.getElementById('deletePhotoForm').submit();
                }
            });
        }

        // Auto dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>