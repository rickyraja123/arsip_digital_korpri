@extends('layouts.app')

@section('title', 'Recovery Database')

@section('content')

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            Recovery Database
        </div>

        <div class="card-body">

            <form action="{{ route('recovery.database') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Upload File Backup (.sql)
                    </label>

                    <input
                        type="file"
                        name="sql_file"
                        class="form-control"
                        accept=".sql"
                        required>
                </div>

                <button type="submit"
                        class="btn btn-danger">
                    Recovery Database
                </button>

            </form>

        </div>
    </div>

</div>

@endsection