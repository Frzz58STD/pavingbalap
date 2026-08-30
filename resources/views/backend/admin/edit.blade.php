@extends('backend.layouts.master')

@section('title', 'Edit Permission Admin')

@section('content')

<div class="row">

    <div class="col-lg-8 mx-auto">

        <div class="card">

            <div class="card-body">

                <div class="mb-4">

                    <h4 class="card-title mb-1">
                        Permission Admin
                    </h4>

                    <p class="text-muted mb-0">
                        {{ $user->name }} —
                        {{ $user->email }}
                    </p>

                </div>


                @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form
                    action="{{ route('admin.admins.update', $user) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    <div class="row">

                        @foreach($permissions as $permission)

                            <div class="col-md-6 mb-3">

                                <div class="form-check">

                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        class="form-check-input"
                                        id="permission_{{ $permission->id }}"
                                        {{ in_array($permission->name, $userPermissions) ? 'checked' : '' }}
                                    >

                                    <label
                                        class="form-check-label"
                                        for="permission_{{ $permission->id }}"
                                    >

                                        {{ $permission->name }}

                                    </label>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    <div class="d-flex gap-2 mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="mdi mdi-content-save"></i>
                            Simpan Permission
                        </button>


                        <a
                            href="{{ route('admin.admins.index') }}"
                            class="btn btn-light"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection