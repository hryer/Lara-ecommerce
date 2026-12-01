@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Login</div>
                <div class="panel-body">
                    <div class="alert alert-info" id="demo-login" style="margin-bottom: 20px;">
                        <strong>Demo</strong> &mdash; this is a public demo, use one of these accounts
                        (data is reset every night):
                        <table class="table table-condensed" style="margin: 10px 0 0; background: transparent;">
                            <tr>
                                <td><b>Admin</b></td>
                                <td>admin@gmail.com</td>
                                <td>admin123</td>
                                <td class="text-right">
                                    <button type="button" class="btn btn-xs btn-primary demo-fill" data-email="admin@gmail.com" data-password="admin123">Use admin</button>
                                </td>
                            </tr>
                            <tr>
                                <td><b>Member</b></td>
                                <td>member@gmail.com</td>
                                <td>member123</td>
                                <td class="text-right">
                                    <button type="button" class="btn btn-xs btn-primary demo-fill" data-email="member@gmail.com" data-password="member123">Use member</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/login') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}">

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password">

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember"> Remember Me
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    Login
                                </button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.demo-fill').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('email').value = btn.getAttribute('data-email');
            document.getElementById('password').value = btn.getAttribute('data-password');
        });
    });
</script>
@endsection
