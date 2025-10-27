@extends('admin.layouts.layout')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">ADD Photo to album</h5>
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        @endif
                        @if (Session::has('done'))
                            <div class="alert alert-success">
                                {{ Session::get('done') }}
                            </div>
                        @endif
                        <!-- General Form Elements -->
                        <form method="POST" action="{{ route('ADD_photo',$albums->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">add photos</label>
                                <div class="col-sm-8">
                                    <input type="file" name="image_path[]" id="files" multiple class="form-control">
                                </div>
                                <p id="error-message" style="color: red; display: none;"></p>
                            </div>
                            <div class="row mb-3 text-center">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">ADD</button>
                                </div>
                            </div>
                        </form><!-- End General Form Elements -->
                        <script>
                            document.querySelector('#files').addEventListener('change', function () {
                                const files = this.files; // Get all selected files
                                const maxSizeMB = 3.5; // Maximum file size in MB
                                let errorMessage = '';

                                // Check each file's size
                                for (let i = 0; i < files.length; i++) {
                                    const file = files[i];
                                    if (file.size > maxSizeMB * 1024 * 1024) {
                                        errorMessage += `File "${file.name}" exceeds the size limit of ${maxSizeMB}MB.\n`;
                                    }
                                }

                                // Display error message or clear it if validation passes
                                if (errorMessage) {
                                    document.getElementById('error-message').textContent = errorMessage.trim();
                                    document.getElementById('error-message').style.display = 'block';
                                    this.value = ''; // Clear the input
                                } else {
                                    document.getElementById('error-message').style.display = 'none';
                                }
                            });
                        </script>

                    </div>
                </div>

            </div>


        </div>
    </section>
@endsection
