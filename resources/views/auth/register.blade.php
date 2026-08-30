

<div class="auth-card">

    <div class="text-center mb-4">

        <h2 class="fw-bold">
            Create Account
        </h2>

        <p class="text-muted">
            Join ShaadiHub to book or grow your business.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('register.store') }}"
        id="registerForm">

        @csrf

        {{-- ACCOUNT TYPE --}}

        <div class="mb-4">

            <label class="form-label fw-semibold">

                Select Account Type

            </label>

            <div class="row g-3">

                <div class="col-6">

                    <label class="role-card">

                        <input
                            type="radio"
                            name="role"
                            value="customer"
                            class="d-none role-radio"
                            checked>

                        <div class="card-box">

                            <i class="fa-solid fa-user"></i>

                            <h6>

                                Customer

                            </h6>

                            <small>

                                Book Vendors

                            </small>

                        </div>

                    </label>

                </div>

                <div class="col-6">

                    <label class="role-card">

                        <input
                            type="radio"
                            name="role"
                            value="vendor"
                            class="d-none role-radio">

                        <div class="card-box">

                            <i class="fa-solid fa-store"></i>

                            <h6>

                                Vendor

                            </h6>

                            <small>

                                Grow Business

                            </small>

                        </div>

                    </label>

                </div>

            </div>

            @error('role')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- NAME --}}

        <div class="mb-3">

            <label class="form-label">

                Full Name

            </label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Enter Full Name"
                value="{{ old('name') }}">

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- MOBILE --}}

        <div class="mb-3">

            <label class="form-label">

                Mobile Number

            </label>

            <input
                type="text"
                name="mobile"
                maxlength="10"
                class="form-control @error('mobile') is-invalid @enderror"
                placeholder="9876543210"
                value="{{ old('mobile') }}">

            @error('mobile')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- EMAIL --}}

        <div class="mb-3">

            <label class="form-label">

                Email Address

            </label>

            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="example@gmail.com"
                value="{{ old('email') }}">

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- PASSWORD --}}

        <div class="mb-3">

            <label class="form-label">

                Password

            </label>

            <div class="input-group">

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="********">

                <button
                    class="btn btn-outline-secondary toggle-password"
                    type="button">

                    <i class="fa-solid fa-eye"></i>

                </button>

            </div>

            <div class="password-strength mt-2">

                <div class="progress">

                    <div
                        class="progress-bar"
                        id="passwordStrength"
                        style="width:0%"></div>

                </div>

                <small
                    id="passwordText"
                    class="text-muted">

                    Password Strength

                </small>

            </div>

            @error('password')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- CONFIRM PASSWORD --}}

        <div class="mb-4">

            <label class="form-label">

                Confirm Password

            </label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirm Password">

        </div>

        {{-- TERMS --}}

        <div class="form-check mb-4">

            <input
                class="form-check-input"
                type="checkbox"
                required>

            <label class="form-check-label">

                I agree to the

                <a href="#">

                    Terms & Conditions

                </a>

            </label>

        </div>

        {{-- BUTTON --}}

        <button
            class="btn btn-primary w-100 btn-lg register-btn">

            <i class="fa-solid fa-user-plus me-2"></i>

            Create Account

        </button>

        <div class="text-center mt-4">

            Already have an account?

            <a href="{{ route('login') }}">

                Login

            </a>

        </div>

    </form>

</div>

