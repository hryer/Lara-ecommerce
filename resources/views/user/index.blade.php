@extends('layouts.admin')

@section('title', 'Users')

@section('admin')
    <div class="page-head">
        <div><h1>Users</h1><p>{{ $users->count() }} {{ \Illuminate\Support\Str::plural('account', $users->count()) }}. Tick the roles and press “Save roles” to change them.</p></div>
        <a class="btn btn-primary" href="{{ url('/newuser') }}"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Add user</a>
    </div>

    <div class="table-wrap">
        <table class="table responsive">
            <thead>
                <tr><th>User</th><th>Date of birth</th><th>Member</th><th>Admin</th><th class="actions"><span class="sr-only">Actions</span></th></tr>
            </thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td class="cell-main">
                        <div class="cell-title">
                            <img class="avatar" src="{{ asset($u->pp) }}" alt="">
                            <div><strong>{{ $u->name }}</strong><span>{{ $u->email }}</span></div>
                        </div>
                    </td>
                    <td data-label="Born">{{ \Illuminate\Support\Carbon::parse($u->dob)->format('j M Y') }}</td>
                    <td data-label="Member"><label class="check"><input type="checkbox" form="role-{{ $u->id }}" name="role_member" {{ $u->hasRole('Member') ? 'checked' : '' }}><span class="sr-only">Member role for {{ $u->name }}</span></label></td>
                    <td data-label="Admin"><label class="check"><input type="checkbox" form="role-{{ $u->id }}" name="role_admin" {{ $u->hasRole('Admin') ? 'checked' : '' }}><span class="sr-only">Admin role for {{ $u->name }}</span></label></td>
                    <td class="actions">
                        <form id="role-{{ $u->id }}" action="{{ url('/assignRole') }}" method="post">
                            {{ csrf_field() }}
                            <input type="hidden" name="email" value="{{ $u->email }}">
                        </form>
                        <div class="btn-row">
                            <button type="submit" form="role-{{ $u->id }}" class="btn btn-sm">Save roles</button>
                            <a class="btn btn-sm" href="{{ url('/editUser/'.$u->id) }}"><svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>Edit</a>
                            <a class="btn btn-sm btn-danger" href="{{ url('/deleteUser/'.$u->id) }}" data-confirm="Delete the account of {{ $u->name }} ({{ $u->email }}) and all of their orders?"><svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg>Delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
