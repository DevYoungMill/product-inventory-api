<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Product Inventory API API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
        href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
        body .content .bash-example code {
            display: none;
        }

        body .content .javascript-example code {
            display: none;
        }
    </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.9.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.9.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

    <a href="#" id="nav-button">
        <span>
            MENU
            <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image" />
        </span>
    </a>
    <div class="tocify-wrapper">

        <div class="lang-selector">
            <button type="button" class="lang-button" data-language-name="bash">bash</button>
            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
        </div>

        <div class="search">
            <input type="text" class="search" id="input-search" placeholder="Search">
        </div>

        <div id="toc">
            <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
            </ul>
            <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
            </ul>
            <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-auth-register">
                        <a href="#endpoints-POSTapi-v1-auth-register">Register.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-auth-login">
                        <a href="#endpoints-POSTapi-v1-auth-login">Login.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-products">
                        <a href="#endpoints-GETapi-v1-products">List products.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-products--product_id-">
                        <a href="#endpoints-GETapi-v1-products--product_id-">Show product.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-auth-logout">
                        <a href="#endpoints-POSTapi-v1-auth-logout">Logout.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-products">
                        <a href="#endpoints-POSTapi-v1-products">Create product.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-products--product_id-">
                        <a href="#endpoints-PUTapi-v1-products--product_id-">Update product.</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-v1-products--product_id-">
                        <a href="#endpoints-DELETEapi-v1-products--product_id-">Delete product.</a>
                    </li>
                </ul>
            </ul>
        </div>

        <ul class="toc-footer" id="toc-footer">
            <!-- <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li> -->
            <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
        </ul>

        <ul class="toc-footer" id="last-updated">
            <li>Last updated: May 3, 2026</li>
        </ul>
    </div>

    <div class="page-wrapper">
        <div class="dark-box"></div>
        <div class="content">
            <h1 id="introduction">Introduction</h1>
            <p>REST API for managing products with UUID identifiers, validation, pagination, filtering, sorting, soft deletes and Sanctum token authentication.</p>
            <aside>
                <strong>Base URL</strong>: <code>http://localhost:8000</code>
            </aside>
            <pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

            <h1 id="authenticating-requests">Authenticating requests</h1>
            <p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_BEARER_TOKEN}"</code></strong>.</p>
            <p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
            <p>Create a token with POST /api/v1/auth/login or POST /api/v1/auth/register, then send it as a Bearer token for create, update and delete requests.</p>

            <h1 id="endpoints">Endpoints</h1>



            <h2 id="endpoints-POSTapi-v1-auth-register">Register.</h2>

            <p>
            </p>

            <p>Creates an API user and returns a Sanctum bearer token.</p>

            <span id="example-requests-POSTapi-v1-auth-register">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"vmqeopfuudtdsufvyvddq\",
    \"email\": \"kunde.eloisa@example.com\",
    \"password\": \"4[*UyPJ\\\"}6\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "vmqeopfuudtdsufvyvddq",
    "email": "kunde.eloisa@example.com",
    "password": "4[*UyPJ\"}6"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-auth-register">
            </span>
            <span id="execution-results-POSTapi-v1-auth-register" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-auth-register"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-register"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-auth-register" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-auth-register">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-auth-register" data-method="POST"
                data-path="api/v1/auth/register"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-register', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-auth-register"
                        onclick="tryItOut('POSTapi-v1-auth-register');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-auth-register"
                        onclick="cancelTryOut('POSTapi-v1-auth-register');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-auth-register"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/auth/register</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="POSTapi-v1-auth-register"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="POSTapi-v1-auth-register"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="name" data-endpoint="POSTapi-v1-auth-register"
                        value="vmqeopfuudtdsufvyvddq"
                        data-component="body">
                    <br>
                    <p>Must not be greater than 255 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="email" data-endpoint="POSTapi-v1-auth-register"
                        value="kunde.eloisa@example.com"
                        data-component="body">
                    <br>
                    <p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>kunde.eloisa@example.com</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="password" data-endpoint="POSTapi-v1-auth-register"
                        value="4[*UyPJ" }6"
                        data-component="body">
                    <br>
                    <p>Must be at least 8 characters. Example: <code>4[*UyPJ"}6</code></p>
                </div>
            </form>

            <h2 id="endpoints-POSTapi-v1-auth-login">Login.</h2>

            <p>
            </p>

            <p>Returns a Sanctum bearer token for an existing user.</p>

            <span id="example-requests-POSTapi-v1-auth-login">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\",
    \"password\": \"O[2UZ5ij-e\\/dl4m{o,\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com",
    "password": "O[2UZ5ij-e\/dl4m{o,"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-auth-login">
            </span>
            <span id="execution-results-POSTapi-v1-auth-login" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-auth-login"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-auth-login" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-auth-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-auth-login" data-method="POST"
                data-path="api/v1/auth/login"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-login', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-auth-login"
                        onclick="tryItOut('POSTapi-v1-auth-login');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-auth-login"
                        onclick="cancelTryOut('POSTapi-v1-auth-login');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-auth-login"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/auth/login</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="POSTapi-v1-auth-login"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="POSTapi-v1-auth-login"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="email" data-endpoint="POSTapi-v1-auth-login"
                        value="qkunze@example.com"
                        data-component="body">
                    <br>
                    <p>Must be a valid email address. Example: <code>qkunze@example.com</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="password" data-endpoint="POSTapi-v1-auth-login"
                        value="O[2UZ5ij-e/dl4m{o,"
                        data-component="body">
                    <br>
                    <p>Example: <code>O[2UZ5ij-e/dl4m{o,</code></p>
                </div>
            </form>

            <h2 id="endpoints-GETapi-v1-products">List products.</h2>

            <p>
            </p>

            <p>Returns a paginated product catalogue. Supports search, price range,
                stock availability and sorting by price or creation date.</p>

            <span id="example-requests-GETapi-v1-products">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"search\": \"vmqeopfuudtdsufvyvddq\",
    \"min_price\": 1,
    \"max_price\": 45,
    \"in_stock\": true,
    \"sort\": \"-created_at\",
    \"per_page\": 13
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "search": "vmqeopfuudtdsufvyvddq",
    "min_price": 1,
    "max_price": 45,
    "in_stock": true,
    "sort": "-created_at",
    "per_page": 13
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-products">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;http://localhost:8000/api/v1/products?page=1&quot;,
        &quot;last&quot;: &quot;http://localhost:8000/api/v1/products?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: null,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost:8000/api/v1/products?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;http://localhost:8000/api/v1/products&quot;,
        &quot;per_page&quot;: 13,
        &quot;to&quot;: null,
        &quot;total&quot;: 0
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-products" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-GETapi-v1-products"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-products" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-products" data-method="GET"
                data-path="api/v1/products"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-products', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-products"
                        onclick="tryItOut('GETapi-v1-products');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-products"
                        onclick="cancelTryOut('GETapi-v1-products');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-products"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/products</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="GETapi-v1-products"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="GETapi-v1-products"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="search" data-endpoint="GETapi-v1-products"
                        value="vmqeopfuudtdsufvyvddq"
                        data-component="body">
                    <br>
                    <p>Must not be greater than 255 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>min_price</code></b>&nbsp;&nbsp;
                    <small>number</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="min_price" data-endpoint="GETapi-v1-products"
                        value="1"
                        data-component="body">
                    <br>
                    <p>Must be at least 0. Example: <code>1</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>max_price</code></b>&nbsp;&nbsp;
                    <small>number</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="max_price" data-endpoint="GETapi-v1-products"
                        value="45"
                        data-component="body">
                    <br>
                    <p>Must be at least 0. Example: <code>45</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>in_stock</code></b>&nbsp;&nbsp;
                    <small>boolean</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <label data-endpoint="GETapi-v1-products" style="display: none">
                        <input type="radio" name="in_stock"
                            value="true"
                            data-endpoint="GETapi-v1-products"
                            data-component="body">
                        <code>true</code>
                    </label>
                    <label data-endpoint="GETapi-v1-products" style="display: none">
                        <input type="radio" name="in_stock"
                            value="false"
                            data-endpoint="GETapi-v1-products"
                            data-component="body">
                        <code>false</code>
                    </label>
                    <br>
                    <p>Example: <code>true</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="sort" data-endpoint="GETapi-v1-products"
                        value="-created_at"
                        data-component="body">
                    <br>
                    <p>Example: <code>-created_at</code></p>
                    Must be one of:
                    <ul style="list-style-type: square;">
                        <li><code>price</code></li>
                        <li><code>-price</code></li>
                        <li><code>created_at</code></li>
                        <li><code>-created_at</code></li>
                    </ul>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="per_page" data-endpoint="GETapi-v1-products"
                        value="13"
                        data-component="body">
                    <br>
                    <p>Must be at least 1. Must not be greater than 100. Example: <code>13</code></p>
                </div>
            </form>

            <h2 id="endpoints-GETapi-v1-products--product_id-">Show product.</h2>

            <p>
            </p>



            <span id="example-requests-GETapi-v1-products--product_id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-products--product_id-">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: &quot;96257eb5-e660-4362-93a8-68ccbf9508c2&quot;,
        &quot;name&quot;: &quot;et sint maiores&quot;,
        &quot;description&quot;: &quot;Tenetur tenetur odit debitis corrupti consequatur dolor vel doloremque. Ut unde eum ipsam quo numquam numquam tenetur. Aut aut dolor omnis aut sequi odio. Ex quaerat earum quia nostrum ut saepe incidunt.&quot;,
        &quot;price&quot;: 2079.12,
        &quot;stock&quot;: 143,
        &quot;in_stock&quot;: true,
        &quot;created_at&quot;: &quot;2026-05-03T08:19:43.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-05-03T08:19:43.000000Z&quot;,
        &quot;deleted_at&quot;: null
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-products--product_id-" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-GETapi-v1-products--product_id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-products--product_id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-products--product_id-" data-method="GET"
                data-path="api/v1/products/{product_id}"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-products--product_id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-products--product_id-"
                        onclick="tryItOut('GETapi-v1-products--product_id-');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-products--product_id-"
                        onclick="cancelTryOut('GETapi-v1-products--product_id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-products--product_id-"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/products/{product_id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="GETapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="GETapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="product_id" data-endpoint="GETapi-v1-products--product_id-"
                        value="96257eb5-e660-4362-93a8-68ccbf9508c2"
                        data-component="url">
                    <br>
                    <p>The ID of the product. Example: <code>96257eb5-e660-4362-93a8-68ccbf9508c2</code></p>
                </div>
            </form>

            <h2 id="endpoints-POSTapi-v1-auth-logout">Logout.</h2>

            <p>
            </p>

            <p>Revokes the current API token.</p>

            <span id="example-requests-POSTapi-v1-auth-logout">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/logout" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/logout"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-auth-logout">
            </span>
            <span id="execution-results-POSTapi-v1-auth-logout" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-auth-logout"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-auth-logout" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-auth-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-auth-logout" data-method="POST"
                data-path="api/v1/auth/logout"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-logout', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-auth-logout"
                        onclick="tryItOut('POSTapi-v1-auth-logout');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-auth-logout"
                        onclick="cancelTryOut('POSTapi-v1-auth-logout');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-auth-logout"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/auth/logout</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="POSTapi-v1-auth-logout"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="POSTapi-v1-auth-logout"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="endpoints-POSTapi-v1-products">Create product.</h2>

            <p>
            </p>

            <p>Requires a Sanctum bearer token.</p>

            <span id="example-requests-POSTapi-v1-products">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Ergonomic Office Chair\",
    \"description\": \"Adjustable chair with breathable mesh and lumbar support.\",
    \"price\": 349.99,
    \"stock\": 42
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Ergonomic Office Chair",
    "description": "Adjustable chair with breathable mesh and lumbar support.",
    "price": 349.99,
    "stock": 42
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-products">
            </span>
            <span id="execution-results-POSTapi-v1-products" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-products"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-products" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-products" data-method="POST"
                data-path="api/v1/products"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-products', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-products"
                        onclick="tryItOut('POSTapi-v1-products');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-products"
                        onclick="cancelTryOut('POSTapi-v1-products');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-products"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/products</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="POSTapi-v1-products"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="POSTapi-v1-products"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="name" data-endpoint="POSTapi-v1-products"
                        value="Ergonomic Office Chair"
                        data-component="body">
                    <br>
                    <p>Product display name. Must not be greater than 255 characters. Example: <code>Ergonomic Office Chair</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="description" data-endpoint="POSTapi-v1-products"
                        value="Adjustable chair with breathable mesh and lumbar support."
                        data-component="body">
                    <br>
                    <p>Detailed product description. Example: <code>Adjustable chair with breathable mesh and lumbar support.</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
                    <small>number</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="price" data-endpoint="POSTapi-v1-products"
                        value="349.99"
                        data-component="body">
                    <br>
                    <p>Selling price. Must be zero or greater. Must be at least 0. Example: <code>349.99</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>stock</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="stock" data-endpoint="POSTapi-v1-products"
                        value="42"
                        data-component="body">
                    <br>
                    <p>Available inventory count. Must be zero or greater. Must be at least 0. Example: <code>42</code></p>
                </div>
            </form>

            <h2 id="endpoints-PUTapi-v1-products--product_id-">Update product.</h2>

            <p>
            </p>

            <p>Requires a Sanctum bearer token.</p>

            <span id="example-requests-PUTapi-v1-products--product_id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Ergonomic Office Chair Pro\",
    \"description\": \"Updated model with reinforced frame and improved lumbar support.\",
    \"price\": 399.99,
    \"stock\": 36
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Ergonomic Office Chair Pro",
    "description": "Updated model with reinforced frame and improved lumbar support.",
    "price": 399.99,
    "stock": 36
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-PUTapi-v1-products--product_id-">
            </span>
            <span id="execution-results-PUTapi-v1-products--product_id-" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-PUTapi-v1-products--product_id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-PUTapi-v1-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-PUTapi-v1-products--product_id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-PUTapi-v1-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-PUTapi-v1-products--product_id-" data-method="PUT"
                data-path="api/v1/products/{product_id}"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-products--product_id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-PUTapi-v1-products--product_id-"
                        onclick="tryItOut('PUTapi-v1-products--product_id-');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-PUTapi-v1-products--product_id-"
                        onclick="cancelTryOut('PUTapi-v1-products--product_id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-PUTapi-v1-products--product_id-"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-darkblue">PUT</small>
                    <b><code>api/v1/products/{product_id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="PUTapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="PUTapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="product_id" data-endpoint="PUTapi-v1-products--product_id-"
                        value="96257eb5-e660-4362-93a8-68ccbf9508c2"
                        data-component="url">
                    <br>
                    <p>The ID of the product. Example: <code>96257eb5-e660-4362-93a8-68ccbf9508c2</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="name" data-endpoint="PUTapi-v1-products--product_id-"
                        value="Ergonomic Office Chair Pro"
                        data-component="body">
                    <br>
                    <p>Product display name. Must not be greater than 255 characters. Example: <code>Ergonomic Office Chair Pro</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="description" data-endpoint="PUTapi-v1-products--product_id-"
                        value="Updated model with reinforced frame and improved lumbar support."
                        data-component="body">
                    <br>
                    <p>Detailed product description. Example: <code>Updated model with reinforced frame and improved lumbar support.</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
                    <small>number</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="price" data-endpoint="PUTapi-v1-products--product_id-"
                        value="399.99"
                        data-component="body">
                    <br>
                    <p>Selling price. Must be zero or greater. Must be at least 0. Example: <code>399.99</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>stock</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none"
                        step="any" name="stock" data-endpoint="PUTapi-v1-products--product_id-"
                        value="36"
                        data-component="body">
                    <br>
                    <p>Available inventory count. Must be zero or greater. Must be at least 0. Example: <code>36</code></p>
                </div>
            </form>

            <h2 id="endpoints-DELETEapi-v1-products--product_id-">Delete product.</h2>

            <p>
            </p>

            <p>Soft deletes a product. Requires a Sanctum bearer token.</p>

            <span id="example-requests-DELETEapi-v1-products--product_id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/products/96257eb5-e660-4362-93a8-68ccbf9508c2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-products--product_id-">
            </span>
            <span id="execution-results-DELETEapi-v1-products--product_id-" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-DELETEapi-v1-products--product_id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-products--product_id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-products--product_id-" data-method="DELETE"
                data-path="api/v1/products/{product_id}"
                data-authed="0"
                data-hasfiles="0"
                data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-products--product_id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-products--product_id-"
                        onclick="tryItOut('DELETEapi-v1-products--product_id-');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-products--product_id-"
                        onclick="cancelTryOut('DELETEapi-v1-products--product_id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-products--product_id-"
                        data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..."
                        hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/products/{product_id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Content-Type" data-endpoint="DELETEapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="Accept" data-endpoint="DELETEapi-v1-products--product_id-"
                        value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none"
                        name="product_id" data-endpoint="DELETEapi-v1-products--product_id-"
                        value="96257eb5-e660-4362-93a8-68ccbf9508c2"
                        data-component="url">
                    <br>
                    <p>The ID of the product. Example: <code>96257eb5-e660-4362-93a8-68ccbf9508c2</code></p>
                </div>
            </form>




        </div>
        <div class="dark-box">
            <div class="lang-selector">
                <button type="button" class="lang-button" data-language-name="bash">bash</button>
                <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
            </div>
        </div>
    </div>
</body>

</html>