<?php include './header.php' ?>

<main class="form w-100 mx-auto my-3 p-3" style="max-width: 400px; border: solid yellowgreen 1px;">
    <form>
        <h1 class="h3 mb-3 fw-normal">Create New Account</h1>
        <div class="form-floating" bis_skin_checked="1">
            <input type="text" class="form-control" id="floatingInput" placeholder="John Doe">
            <label for="floatingInput">Full Name</label>
        </div>
        <div class="form-floating" bis_skin_checked="1">
            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
            <label for="floatingInput">Email address</label>
        </div>
        <div class="form-floating" bis_skin_checked="1">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
            <label for="floatingPassword">Password</label>
        </div>
        <div class="form-floating" bis_skin_checked="1">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Confirm Password">
            <label for="floatingPassword">Confirm Password</label>
        </div>
        <div class="form-check text-start my-3" bis_skin_checked="1">
            <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault">
            <label class="form-check-label" for="checkDefault">
                I agree to the terms and conditions.
            </label>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">Register</button>
        <div class="mt-3">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </form>
</main>

<?php include './dashboard/footer.php' ?>