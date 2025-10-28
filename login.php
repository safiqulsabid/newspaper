<?php include './header.php' ?>

<main class="form w-100 mx-auto my-3 p-3" style="max-width: 400px; border: solid yellowgreen 1px;">
    <form>
        <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
        <div class="form-floating" bis_skin_checked="1"> <input type="email" class="form-control" id="floatingInput"
                placeholder="name@example.com"> <label for="floatingInput">Email address</label> </div>
        <div class="form-floating" bis_skin_checked="1"> <input type="password" class="form-control"
                id="floatingPassword" placeholder="Password"> <label for="floatingPassword">Password</label> </div>
        <div class="form-check text-start my-3" bis_skin_checked="1"> <input class="form-check-input" type="checkbox"
                value="remember-me" id="checkDefault"> <label class="form-check-label" for="checkDefault">
                Remember me
            </label> </div> <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
            <div class="mt-3">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
    </form>
</main>

<?php include './dashboard/footer.php' ?>