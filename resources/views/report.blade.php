<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learning and Development Report - Abdelrahman Ahmed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  @page { size: A4; margin: 18mm; }
  html { scroll-behavior: smooth; }
  body {
    font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    color: #1f2937;
    line-height: 1.7;
    font-size: 14px;
    max-width: 800px;
    margin: 30px auto;
    padding: 0 20px;
  }
  nav.quick-nav {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 22px;
    padding: 12px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
  }
  nav.quick-nav a {
    text-decoration: none;
    color: #1e3a8a;
    background: #ffffff;
    border: 1px solid #93c5fd;
    padding: 6px 14px;
    border-radius: 7px;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.2s ease;
  }
  nav.quick-nav a:hover {
    background: #2563eb;
    color: #ffffff;
    border-color: #2563eb;
  }
  section[id] {
    scroll-margin-top: 20px;
  }
  header {
    text-align: center;
    border-bottom: 3px solid #2563eb;
    padding-bottom: 14px;
    margin-bottom: 24px;
  }
  header h1 { margin: 0 0 6px; font-size: 24px; color: #1e3a8a; }
  header p { margin: 2px 0; color: #4b5563; }
  h2 {
    font-size: 18px;
    color: #1e3a8a;
    border-left: 5px solid #2563eb;
    padding-left: 10px;
    margin: 28px 0 10px;
  }
  h3 { font-size: 15px; margin: 16px 0 6px; color: #111827; }
  ul { padding-left: 22px; margin: 6px 0; }
  li { margin-bottom: 4px; }
  .blank {
    border-bottom: 1px dashed #9ca3af;
    min-height: 22px;
    display: block;
    color: #9ca3af;
    margin: 6px 0;
  }
  .note {
    background: #f3f4f6;
    border-radius: 6px;
    padding: 10px 14px;
    margin: 8px 0;
  }
  code { font-family: Consolas, monospace; }
  @media print {
    
    body { margin: 0; padding: 0; max-width: none; }
    h2 { break-after: avoid; }
  }
</style>
</head>
<body>

@verbatim


<header>
  <h1>Learning and Development Report - Web Development</h1>
  <p><strong>Name:</strong> Abdelrahman Ahmed</p>
  <p><strong>Period:</strong> October 14, 2026 to December 7, 2026</p>
</header>

<nav class="quick-nav" aria-label="Sections navigation">
  <a href="#html-css">1. HTML &amp; CSS</a>
  <a href="#javascript">2. JavaScript</a>
  <a href="#php">3. PHP</a>
  <a href="#laravel">4. Laravel</a>
  <a href="#links" >5.Links</a>
</nav>

<section id="html-css">
  <h2>1.HTML &amp; CSS</h2>
  <p>Building structured, responsive, and interactive interfaces across web and dashboard projects, progressing from foundational markup and styling to tables, forms, grids, and layout systems:</p>

  <h3>HTML Fundamentals</h3>
  <ul>
    <li>Document structure: <code>&lt;!DOCTYPE html&gt;</code>, <code>&lt;html&gt;</code>, <code>&lt;head&gt;</code>, and <code>&lt;body&gt;</code>, along with meta tags like <code>charset</code> and <code>viewport</code>.</li>
    <li>Semantic elements: <code>&lt;nav&gt;</code>, <code>&lt;section&gt;</code>, <code>&lt;header&gt;</code>, <code>&lt;main&gt;</code>, and <code>&lt;footer&gt;</code> for clear page hierarchy and readability.</li>
    <li>Text, links, and media: headings, paragraphs, lists, anchor tags, images, and <code>accept</code> attributes on file inputs.</li>
  </ul>

  <h3>Forms &amp; Inputs</h3>
  <ul>
    <li>Form submission attributes: <code>action</code>, <code>method</code> (<code>GET</code> / <code>POST</code>), and <code>enctype="multipart/form-data"</code> for file uploads.</li>
    <li>Input types and controls: <code>text</code>, <code>number</code> (with <code>step</code>, <code>min</code>, <code>max</code>), <code>date</code>, <code>file</code>, <code>select</code> dropdowns, and <code>hidden</code> inputs for passing context.</li>
    <li>Validation and user feedback: <code>required</code> attributes, buttons with <code>type="button"</code> vs <code>type="submit"</code>, and alert/status containers.</li>
  </ul>

  <h3>Tables &amp; Structured Data</h3>
  <ul>
    <li>Table layout: <code>&lt;table&gt;</code>, <code>&lt;thead&gt;</code>, <code>&lt;tbody&gt;</code>, <code>&lt;tr&gt;</code>, <code>&lt;th&gt;</code>, and <code>&lt;td&gt;</code> for presenting reports, metrics, and records cleanly.</li>
    <li>Column and row spanning: using <code>colspan</code> and <code>rowspan</code> for summary rows, totals, and grouped headers.</li>
  </ul>

  <h3>CSS Fundamentals &amp; Box Model</h3>
  <ul>
    <li>Selectors and specificity: element, class (<code>.</code>), ID (<code>#</code>), attribute selectors, and understanding cascade/override behavior.</li>
    <li>The Box Model: <code>content</code>, <code>padding</code>, <code>margin</code>, <code>border</code>, and <code>box-sizing: border-box</code> to control spacing and sizing without unexpected overflow.</li>
    <li>Typography and colors: font families, sizes, weights, line height, text alignment, and color/background styling.</li>
  </ul>

  <h3>Grid, Flexbox &amp; Responsive Layout</h3>
  <ul>
    <li>CSS Grid and Flexbox: structuring multi-column layouts, cards, alignment, gaps, and responsive wrapping across screen sizes.</li>
    <li>Media queries and breakpoints: adapting layouts, spacing, and visibility between desktop and mobile viewports.</li>
  </ul>

  <h3>Positioning, States &amp; Visual Polish</h3>
  <ul>
    <li>Positioning and display: <code>static</code>, <code>relative</code>, <code>absolute</code>, <code>fixed</code>, <code>sticky</code>, and toggling visibility with <code>display</code> or utility classes.</li>
    <li>Interactive states and transitions: <code>:hover</code>, <code>:focus</code>, <code>:disabled</code>, smooth transitions, borders, shadows, and clean visual hierarchy.</li>
    <li>Print and export styling: keeping styles clean and predictable for printed views and document exports.</li>
  </ul>

</section>

<section id="javascript">
    <h2>2. JavaScript</h2>
    <p>I built a multi-page <strong>E-commerce store</strong> (<code>login_to_products</code>, <code>products_page</code>, <code>checkout</code>, and <code>project_managerPage</code>) using vanilla JavaScript, HTML, and CSS, covering user authentication, an admin data management dashboard, a storefront with live search and cart tracking, and a checkout flow with stock updates. Through this project I applied the following:</p>

    <h3>2.1 DOM Manipulation &amp; Dynamic Rendering</h3>
    <ul>
      <li>Creating elements dynamically with <code>document.createElement</code> and rendering product cards, multiple product images per item, prices, descriptions, and checkout summaries with template literals and <code>innerHTML</code>.</li>
      <li>Querying and binding DOM elements with <code>querySelector</code> and handling click and submit events (<code>addEventListener</code>, <code>e.preventDefault()</code>) for login validation, adding items to the cart, live search filtering, resetting filters, and completing checkout.</li>
      <li>Toggling element visibility (<code>display: none</code>) and triggering CSS keyframe animations (<code>cart-anim</code> / <code>cartFlash</code>) with <code>classList.add</code>, <code>classList.remove</code>, and <code>setTimeout</code>.</li>
    </ul>

    <h3>2.2 Browser Storage (<code>localStorage</code>) &amp; JSON</h3>
    <ul>
      <li>Persisting application state across pages and sessions using <code>localStorage.getItem</code>, <code>setItem</code>, and <code>removeItem</code> (such as user credentials, <code>Saved products</code>, and <code>Purchesd</code> cart items).</li>
      <li>Converting between JSON strings and JavaScript objects/arrays with <code>JSON.stringify</code> and <code>JSON.parse</code>, with safe fallbacks when storage is empty.</li>
    </ul>

    <h3>2.3 E-Commerce &amp; State Logic</h3>
    <ul>
      <li>Tracking cart item count and running totals dynamically as products are added, updating the header cart badge in real time, and displaying the final total on the checkout page.</li>
      <li>Updating product stock quantities on checkout using <code>.find()</code>, <code>parseInt</code>/<code>parseFloat</code>, and stock guard checks before saving updated inventory back to <code>localStorage</code>, clearing the cart, and reloading the view.</li>
      <li>Filtering rendered product cards in real time by caching card references and matching trimmed lowercase search input against product names, plus restoring the full list on reset.</li>
    </ul>

    <h3>2.4 Navigation &amp; UI Layout Integration</h3>
    <ul>
      <li>Navigating between pages using <code>location.replace</code> for login flow, <code>window.open</code> for opening the checkout view, and <code>window.location.reload()</code> after order confirmation.</li>
      <li>Structuring layouts with Flexbox and CSS Grid (including multi-column grids for product and user rows, sticky headers, hover transitions, and focus states).</li>
    </ul>

    <h3>2.5 Project Logic</h3>
    <ul>
      <li>Validating username and password against stored credentials in <code>localStorage</code> before redirecting to the products page.</li>
      <li>Incrementing cart item count and total price on each product click, saving selected items under <code>Purchesd</code>, and animating the cart badge.</li>
      <li>Filtering displayed product cards and dividers dynamically by search text, and restoring all items when resetting.</li>
      <li>Calculating total checkout amount, decrementing matching product stock in <code>Saved products</code> (preventing negative stock), clearing <code>Purchesd</code>, and reloading.</li>
    </ul>

    <h3>2.6 Key Things I Learned</h3>
    <ul>
      <li><strong>Client-Side Persistence &amp; Serialization:</strong> Using <code>localStorage</code> with <code>JSON.stringify</code> and <code>JSON.parse</code> to share users, products, and cart data across separate HTML pages without a backend.</li>
      <li><strong>Dynamic DOM Construction:</strong> Building complete UI cards, image galleries, and checkout summaries programmatically using <code>document.createElement</code>, <code>appendChild</code>, and template literals.</li>
      <li><strong>Event-Driven Interactivity:</strong> Managing user flows with <code>addEventListener</code> and preventing unintended form submissions using <code>e.preventDefault()</code>.</li>
      <li><strong>Array Methods &amp; Data Lookup:</strong> Iterating over product lists with <code>forEach</code>, pushing cart items with <code>push</code>, and matching purchased items against inventory using <code>find</code>.</li>
      <li><strong>Input Sanitization &amp; Type Conversion:</strong> Cleaning user inputs with <code>trim()</code> and <code>toLowerCase()</code>, and safely converting string values to numbers with <code>parseFloat</code> and <code>parseInt</code>.</li>
      <li><strong>In-Memory Search &amp; Filtering:</strong> Caching rendered DOM nodes in an array to show and hide matching items instantaneously without re-rendering the entire page.</li>
      <li><strong>UI Feedback &amp; CSS Animation Control:</strong> Coordinating JavaScript timers (<code>setTimeout</code>) with CSS <code>@keyframes</code> animations and classes to give visual feedback when items are added to the cart.</li>
      <li><strong>Multi-Page Flow &amp; Edge-Case Handling:</strong> Guarding against empty carts, invalid credentials, and zero-stock items while managing navigation via <code>location.replace</code>, <code>window.open</code>, and <code>location.reload</code>.</li>
    </ul>
</section>

<section id="php">
  <h2>3. PHP</h2>
  <div class="note">I started learning PHP and rebuilt the E-commerce project using the same concept, transforming it into a full-stack database-driven web application with separate customer and admin/manager workflows.</div>

  <h3>3.1 What I Built in the Project</h3>
  <ul>
    <li><strong>Authentication &amp; Account Registration:</strong> Built customer (<code>signup_user.php</code>) and employee (<code>admin_signup.php</code>) registration pages with input sanitization, length/format validation, duplicate email/phone checks across tables using SQL <code>UNION</code>, password hashing (<code>password_hash</code>), UUID v4 generation (<code>random_bytes</code>), and MySQL connectivity via <code>mysqli</code> (<code>database.php</code>).</li>
    <li><strong>Customer Storefront &amp; Interactive Cart:</strong> Developed <code>user_page.php</code> displaying products with dynamic stock states (In Stock, Low Stock warning when below 5 units, and Out of Stock), session-based shopping cart management (<code>$_SESSION['cart']</code>) with increment/decrement quantity controls capped by available stock, price sorting (Low to High / High to Low), a user profile dropdown, and scroll position restoration via <code>sessionStorage</code>.</li>
    <li><strong>Checkout &amp; Inventory Deduction:</strong> Implemented <code>checkout.php</code> to review cart items, calculate item subtotals and grand totals, clear the cart with flash feedback messages, generate a unique purchase UUID per order, insert order records into the <code>purchased</code> table, and deduct purchased quantities from product stock in MySQL.</li>
    <li><strong>Role-Based Admin &amp; Manager Dashboard:</strong> Built role-protected management tools using a backed PHP <code>enum</code> (<code>enum_roles.php</code>) and session role verification, including conditional admin UI controls (<code>check_admin_btn_add_employee.php</code>) and a modal confirmation workflow before permanently deleting products (<code>delete_product_cofirm.php</code>).</li>
    <li><strong>Live AJAX Search &amp; Financial Summary Reports:</strong> Created asynchronous search endpoints (<code>search_users.php</code> and <code>search_user_products.php</code>) triggered via JavaScript <code>fetch()</code> to search users by name, email, phone, or code with total spending calculated via <code>LEFT JOIN</code> and <code>SUM()</code>, alongside an admin summary report (<code>get_summary.php</code>) computing units sold, per-unit profit, total profit per product, overall store profit, and multi-column sorting.</li>
  </ul>

  <h3>3.2 Project Logic</h3>
  <ul>
    <li>Validating user and employee inputs, checking duplicate emails/phones across tables with <code>UNION</code>, hashing passwords, and assigning UUID v4 codes or role enums.</li>
    <li>Managing cart state in <code>$_SESSION['cart']</code> with stock checks, low-stock warnings (&lt; 5), quantity adjustments, cart clearing, and price sorting.</li>
    <li>Recording purchases per quantity under a shared order UUID in <code>purchased</code>, deducting sold stock in <code>products</code>, and resetting the cart.</li>
    <li>Restricting admin actions and summary reports by session role, and computing sold counts, per-product profit, and total profit via <code>LEFT JOIN</code> and aggregates.</li>
    <li>Running live searches on queries of 3+ characters via <code>fetch()</code> and returning matching rows or spending totals.</li>
  </ul>

  <h3>3.3 Key Things I Learned</h3>
  <ul>
    <li><strong>Sessions &amp; State Management:</strong> Using <code>session_start()</code> and <code>$_SESSION</code> to persist shopping cart items, logged-in user and employee identities, access roles, and one-time flash notifications across HTTP requests.</li>
    <li><strong>MySQL &amp; Relational Queries with <code>mysqli</code>:</strong> Connecting to MySQL and writing <code>SELECT</code>, <code>INSERT</code>, <code>UPDATE</code>, and <code>UNION</code> queries, as well as multi-table <code>LEFT JOIN</code> queries with <code>GROUP BY</code> and aggregate functions (<code>SUM</code>, <code>COUNT</code>, <code>COALESCE</code>).</li>
    <li><strong>Prepared Statements &amp; Injection Prevention:</strong> Protecting database queries using parameterized prepared statements (<code>mysqli_prepare</code>, <code>mysqli_stmt_bind_param</code>, <code>mysqli_stmt_execute</code>) alongside escaping techniques.</li>
    <li><strong>Input Validation, Sanitization &amp; XSS Protection:</strong> Filtering form inputs with <code>filter_input</code> (<code>FILTER_SANITIZE_SPECIAL_CHARS</code>, <code>FILTER_SANITIZE_EMAIL</code>, <code>FILTER_SANITIZE_NUMBER_INT</code>), validating formats with <code>ctype_digit</code>, and escaping output with <code>htmlspecialchars</code>.</li>
    <li><strong>Password Security &amp; Unique Identifiers:</strong> Securing user and employee credentials with <code>password_hash(..., PASSWORD_DEFAULT)</code> and generating cryptographically random UUID v4 codes for users and purchase transactions.</li>
    <li><strong>Role-Based Access Control &amp; PHP Enums:</strong> Restricting sensitive pages, actions, and profit reports by verifying session roles, and modeling fixed role values cleanly using a PHP 8 backed <code>enum</code>.</li>
    <li><strong>AJAX Integration with <code>fetch()</code> &amp; PHP Endpoints:</strong> Connecting front-end JavaScript <code>fetch()</code> requests with backend PHP scripts to return dynamic HTML fragments for instant product and customer search without page reloads.</li>
    <li><strong>HTTP Redirects &amp; Exception Handling:</strong> Applying the Post/Redirect/Get (PRG) pattern with <code>header("Location: ...")</code> and <code>exit()</code> to prevent duplicate form submissions, and handling database errors with <code>try / catch</code> blocks and MySQL error codes.</li>
  </ul>
</section>

<section id="laravel">
  <h2>4. Laravel</h2>
  <p>My most recent project is a <strong>Laravel attendance and payroll report application</strong>. Through this project I learned the following:</p>

  <h3>4.1 Laravel Fundamentals</h3>
  <ul>
    <li>Project structure: Routes, Controllers, Views, and Models.</li>
    <li>Creating named routes, passing route parameters, and using <code>getRouteKeyName</code> to search by PIN instead of ID.</li>
    <li>Useful commands: <code>route:list</code>, <code>route:clear</code>, <code>make:livewire</code>, and <code>make:export</code>.</li>
    <li>Eloquent: <code>firstOrCreate</code>, <code>whereBetween</code>, <code>groupBy</code>, and <code>orderBy</code>.</li>
    <li>Reading Laravel error pages and identifying the line that caused the error.</li>
  </ul>

  <h3>4.2 Blade</h3>
  <ul>
    <li><code>{{ }}</code> for displaying values, and <code>@if</code>, <code>@forelse</code>, and <code>@error</code> for conditions, lists, and validation errors.</li>
    <li><code>@csrf</code> for standard forms, and how Livewire removes the need for it.</li>
    <li>The difference between <code>@include</code> and <code>&lt;livewire:...&gt;</code>.</li>
  </ul>

  <h3>4.3 Livewire v4</h3>
  <ul>
    <li>Single-File Components: PHP and HTML in one file.</li>
    <li><code>wire:model</code> to bind an input to a property, and <code>wire:submit</code> to call a method without page reload.</li>
    <li><code>wire:loading</code>, <code>wire:target</code>, <code>wire:loading.remove</code>, and <code>wire:loading.attr</code> to control visibility and disabled states.</li>
    <li><code>WithFileUploads</code> and how uploaded files are stored temporarily before <code>save()</code> runs.</li>
    <li>Validation using <code>#[Validate]</code> and <code>$this->validate()</code>.</li>
    <li>Livewire uses AJAX behind the scenes, so it does not need <code>action</code> or <code>@csrf</code>.</li>
  </ul>

  <h3>4.4 Alpine.js</h3>
  <ul>
    <li><code>x-data</code> to define local state, <code>x-on:</code> to listen to events, and <code>.window</code> for events dispatched on the window.</li>
    <li><code>$event.detail</code> to read the data carried by an event.</li>
    <li><code>:style</code> and <code>x-text</code> to bind HTML to JavaScript values.</li>
  </ul>

  <h3>4.5 PHP Within Laravel</h3>
  <ul>
    <li>Nullable types such as <code>?string</code>, and the difference between <code>??</code> and <code>?:</code>.</li>
    <li><code>compact()</code> and how it uses variable names.</li>
    <li><code>simplexml_load_file</code>, <code>xpath('//ROW')</code>, and <code>attributes()</code> for reading XML files.</li>
    <li><code>Carbon::createFromFormat</code> and <code>Carbon::parse</code> for handling dates.</li>
    <li>Constructor property promotion and passing data into an Export class.</li>
  </ul>

  <h3>4.6 Bootstrap 5</h3>
  <ul>
    <li>Using cards, alerts, progress bars, and spinners.</li>
    <li>Enlarging progress bars with <code>style="height"</code>, and using <code>fw-bold</code> and <code>fs-6</code>.</li>
  </ul>

  <h3>4.7 Excel and PDF Export</h3>
  <ul>
    <li><code>maatwebsite/excel</code>: creating Export classes, using <code>FromView</code>, and <code>Excel::download</code>.</li>
    <li>Excel supports only limited HTML, so styling must be applied inline.</li>
    <li><code>dompdf</code> and using <code>stream</code> to display PDFs in the browser.</li>
    <li>PhpSpreadsheet requires the <code>ext-gd</code> extension, which is enabled in <code>php.ini</code>.</li>
  </ul>

  <h3>4.8 Project Logic</h3>
  <ul>
    <li>Reading attendance data from an XML file exported by the fingerprint device, and preventing duplicates with <code>firstOrCreate</code>.</li>
    <li>Classifying punches as check-in or check-out based on the 13:00 cutoff.</li>
    <li>Calculating late arrivals, overtime, and deductions using enum-based rule tables.</li>
    <li>Salary calculation: monthly salary ÷ 30 for the daily rate, and ÷ 10 for the hourly rate.</li>
    <li>Bonus and raise calculation, and storing the bonus month in the session.</li>
  </ul>

  <h3>4.9 General Concepts</h3>
  <ul>
    <li>The difference between a Controller and a Component, and when to use each.</li>
    <li>The <code>accept</code> attribute in HTML is not a security measure; validation must always be done on the server.</li>
  </ul>
</section>

<section id="links">
  <h2>5.Links</h2>
  <p>My GitHub Link to view all the projects.</p>
  <a href="https://github.com/AbdelrhmanAhmed-web?tab=repositories"
    target="_blank"
    rel="noopener noreferrer"
    class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 fw-semibold rounded-3 shadow-sm">
    <span>GitHub</span>
    <span>↗</span>
  </a>
</section>
@endverbatim

</body>
</html>