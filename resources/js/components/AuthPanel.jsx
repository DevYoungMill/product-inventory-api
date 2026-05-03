import Spinner from "./Spinner";

export default function AuthPanel({
    auth,
    authMode,
    isAuthenticated,
    isSubmitting,
    onAuthChange,
    onAuthModeChange,
    onLogout,
    onSubmit,
    user,
}) {
    if (isAuthenticated) {
        return (
            <section className="panel-block access-card">
                <div className="panel-heading">
                    <h2>Assessed</h2>
                    <button
                        type="button"
                        className="ghost-button"
                        onClick={onLogout}
                    >
                        Logout
                    </button>
                </div>

                <div className="user-summary">
                    <span className="user-avatar">
                        {(user?.name || "U").slice(0, 1).toUpperCase()}
                    </span>
                    <div>
                        <strong>{user?.name || "Signed in user"}</strong>
                        {user?.email && <span>{user.email}</span>}
                    </div>
                </div>
            </section>
        );
    }

    return (
        <form onSubmit={onSubmit} className="panel-block">
            <div className="panel-heading">
                <h2>Access</h2>
            </div>

            <div className="segmented">
                <button
                    type="button"
                    className={authMode === "login" ? "active" : ""}
                    onClick={() => onAuthModeChange("login")}
                >
                    Login
                </button>
                <button
                    type="button"
                    className={authMode === "register" ? "active" : ""}
                    onClick={() => onAuthModeChange("register")}
                >
                    Register
                </button>
            </div>

            {authMode === "register" && (
                <label>
                    Name
                    <input
                        placeholder="Jane Manager"
                        value={auth.name}
                        onChange={(event) =>
                            onAuthChange("name", event.target.value)
                        }
                    />
                </label>
            )}

            <label>
                Email
                <input
                    placeholder="manager@example.com"
                    value={auth.email}
                    onChange={(event) =>
                        onAuthChange("email", event.target.value)
                    }
                />
            </label>

            <label>
                Password
                <input
                    type="password"
                    placeholder="Enter your password"
                    value={auth.password}
                    onChange={(event) =>
                        onAuthChange("password", event.target.value)
                    }
                />
            </label>

            <button
                className="primary-button"
                type="submit"
                disabled={isSubmitting}
            >
                {isSubmitting
                    ? (
                          <Spinner
                              label={
                                  authMode === "register"
                                      ? "Creating account"
                                      : "Assessing"
                              }
                          />
                      )
                    : authMode === "register"
                      ? "Create Account"
                      : "Get Assess"}
            </button>
        </form>
    );
}
