@extends('layouts.master')

@section('content')

<div class="form-container">
    <h2>Register</h2>

    @if(isset($error))
        <div class="error" style="color: red; margin-bottom: 20px; text-align: center;">{{ $error }}</div>
    @endif

    <form method="POST" action="index.php?page=auth_register">
        <input type="hidden" name="csrf" value="{{ $_SESSION['csrf'] }}">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-add" style="width: 100%; justify-content: center;">Register</button>
        </div>
        <p style="margin-top: 15px; text-align: center;">Already have an account? <a href="index.php?page=login" style="color: #667eea; font-weight: 600;">Login here</a></p>
    </form>
</div>
@endsection
