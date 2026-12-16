#  ‌ ‌  (Security & Standards Ruleset)

>   ‌     PHP/JS       ‌.
>  **Cursor**: ‌ ‌    `.cursor/rules/wordpress.mdc`  ( ).
>  **Claude Code**  ‌ ‌: `CLAUDE.md`  `AGENTS.md`  ‌      ‌.
>
> **‌ :** PHP ≥ 8.1  WordPress ≥ 6.8. WPLand Core `>= 0.3.0`  `< 0.4.0`    namespace  `WPLand\Core` .    `src/`  ‌ HTTP  `app/`  namespace `WPLand\PluginTemplate\` .  `wpland_pt_` / `WPLAND_PT_`  text domain  slug (`wpland-plugin-template`)    `scripts/init.sh`  ‌  ‌.
>
> ** WPLand Core:**   `docs/architecture.md`.    .      `__()`, `esc_html__()`  `@wordpress/i18n`  text domain  slug . `src/Text.php`  ‌    `catalog()`  literal   `__()` ‌.   `languages/`  ‌     `esc_html()`  ‌.      `WPLAND_PT_FILE` ( `__FILE__`)    WPLand Core  ‌. capability   REST  `WPLAND_PT_CAPABILITY` . CSS     (`docs/design-system.md`).
>
> ** **:   «‌»  ‌        :
> **Validate → Sanitize () → Prepare () → Escape ()**.        .

---

## 0)  ‌ (Non‑Negotiable)

‌    .         patch:

1. **    sanitize**  ‌ (`$_POST`, `$_GET`, `$_REQUEST`, `$_SERVER`, `$_COOKIE`, ‌ REST/AJAX).
2. **   escape**  ‌ ( ‌  «  » ).
3. **  SQL  `$wpdb->prepare()`**     ‌.
4. **  PHP**  ABSPATH guard  ‌.
5. ** action ‌ state** (POST/AJAX/REST)  **nonce**   **capability check** .
6. ** `die`/`exit`/`wp_die`**      ‌. `exit`      : () ABSPATH guard () `WP_UNINSTALL_PLUGIN` guard  `uninstall.php` ()    `wp_safe_redirect()` ()    AJAX  `wp_send_json_*` ()      . ‌   `WP_Error`  exception ‌.
7. ** REST route   Ability**  `permission_callback`     /  « » .

---

## 1)   — Sanitization & Validation

  Superglobal   .   existence check  unslash  sanitize  validate.

**❌ :**
```php
$name  = $_POST['name'];
$id    = $_GET['invoice_id'];
$email = $_POST['email'];
update_option( 'wpland_pt_setting', $_POST['value'] );
```

**✅ :**
```php
$name  = isset( $_POST['name'] )
    ? sanitize_text_field( wp_unslash( $_POST['name'] ) )
    : '';

$id    = isset( $_GET['invoice_id'] ) ? absint( $_GET['invoice_id'] ) : 0;

$email = isset( $_POST['email'] )
    ? sanitize_email( wp_unslash( $_POST['email'] ) )
    : '';
if ( ! is_email( $email ) ) {
    return new WP_Error( 'invalid_email', __( 'Invalid email address.', 'wpland-plugin-template' ) );
}
```

**      :**

|   |  sanitize |
|---|---|
|  ‌ | `sanitize_text_field()` |
|   (textarea) | `sanitize_textarea_field()` |
|  | `sanitize_email()` |
|    (ID) | `absint()` |
|   | `intval()` |
|   | `floatval()` |
| URL | `esc_url_raw()` |
| /slug | `sanitize_key()` / `sanitize_title()` |
|   | `sanitize_file_name()` |
| HTML  () | `wp_kses_post()` |
| HTML  ‌  | `wp_kses( $val, $allowed )` |
|   `$_POST` | `map_deep( wp_unslash( $_POST[ $key ] ), 'sanitize_text_field' )`    . : `Support\Posted::array()` |
|  hex | `sanitize_hex_color()` |
| JSON | `json_decode()` +   |

** :**
-  `wp_unslash()`   sanitize  ‌ Superglobal   ‌  slash ‌.
- **Validate ≠ Sanitize**. sanitize    ‌ validate    ‌ ( « ID    » «   whitelist  »).
-    ‌  (dropdown/status)  **whitelist**    sanitize:
  ```php
  $status = $_POST['status'] ?? '';
  $allowed = array( 'paid', 'pending', 'failed' );
  if ( ! in_array( $status, $allowed, true ) ) {
      $status = 'pending';
  }
  ```

---

## 2)   — Output Escaping

**   ‌  escape  (Late Escaping)**      .

**❌ :**
```php
echo $invoice->title;
echo '<input value="' . $value . '">';
echo '<a href="' . $url . '">link</a>';
_e( $dynamic_text, 'wpland-plugin-template' ); //     = 
```

**✅ :**
```php
echo esc_html( $invoice->title );
echo '<input value="' . esc_attr( $value ) . '">';
echo '<a href="' . esc_url( $url ) . '">' . esc_html__( 'link', 'wpland-plugin-template' ) . '</a>';
echo wp_kses_post( $rich_content ); //    HTML   
```

** context :**

|   ‌ |  escape |
|---|---|
|   HTML | `esc_html()` |
|  attribute | `esc_attr()` |
| URL (href/src) | `esc_url()` |
|   `<textarea>` | `esc_textarea()` |
|  JavaScript | `esc_js()` ( `wp_json_encode()`) |
| HTML    | `wp_kses_post()`  `wp_kses()` |
|  + escape | `esc_html__()`, `esc_attr__()`, `esc_html_e()` |

** :**
-   `get_option()`, `$wpdb->get_var()`,      escape ‌ (  «» ).
-   URL  attribute  `esc_url()`  .
-     ‌ string  `__()` / `_e()`   literal.

---

## 3)   — SQL & `$wpdb`

     ****  `prepare()`  . Concatenation  .

**❌ :**
```php
$wpdb->query( "DELETE FROM {$wpdb->prefix}invoices WHERE id = " . $id );
$results = $wpdb->get_results( "SELECT * FROM my_table WHERE status = '$status'" );
```

**✅ :**
```php
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->prefix}invoices WHERE id = %d",
        $id
    )
);

$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}invoices WHERE status = %s",
        $status
    )
);
```

** :**
- placeholder: `%d`   `%f`  `%s` .  `%s`  ‌ **** `prepare`  ‌.
-      prepare  ‌   whitelist     .
-  `IN (...)`  placeholder   :
  ```php
  $ids          = array_map( 'absint', $ids );
  $placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
  $sql          = $wpdb->prepare( "SELECT * FROM $table WHERE id IN ($placeholders)", $ids );
  ```
-    ‌    API    (`WP_Query`, `get_posts`, `get_option`, `update_post_meta`).
-  `LIKE`  `$wpdb->esc_like()`  : `'%' . $wpdb->esc_like( $term ) . '%'`.

---

## 4) CSRF   — Nonce & Capability

****   (submit  AJAX REST  /)  ** nonce   capability**  .     ‌: nonce ‌ «    » capability ‌ «   ».

**✅  :**
```php
//   :
wp_nonce_field( 'save_invoice_action', 'invoice_nonce' );

//  :
if (
    ! isset( $_POST['invoice_nonce'] ) ||
    ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['invoice_nonce'] ) ), 'save_invoice_action' )
) {
    return new WP_Error( 'bad_nonce', __( 'Security check failed.', 'wpland-plugin-template' ) );
}

if ( ! current_user_can( 'manage_options' ) ) {
    return new WP_Error( 'forbidden', __( 'You are not allowed to do this.', 'wpland-plugin-template' ) );
}
//    WP_Error    ‌   wp_admin_notice()   ( wp_die / die).
```

** :**
- capability    : `manage_options` () `edit_posts` `edit_others_posts`  capability .   `is_admin()` (  ‌  ‌      ).
- ‌ action  URL   `wp_nonce_url()`    `check_admin_referer()`  .
-       «      ‌» →    .

---

## 5)    — ABSPATH Guard

  ****  PHP (    ‌  docblock     docblock)  .  : `uninstall.php`  guard  `WP_UNINSTALL_PLUGIN`   ‌ `index.php` :

```php
<?php
defined( 'ABSPATH' ) || exit;
```

-        `exit`  (   ).
-  ‌ template/partial  `render.php` ‌   .
-       URL   .

---

## 6)  Asset — Enqueue

 `<script>`  `<link>`  `<style>`    HTML  .   enqueue API  .

**❌ :**
```php
echo '<link rel="stylesheet" href="' . plugins_url( 'css/admin.css', __FILE__ ) . '">';
echo '<script src="..."></script>';
```

**✅ :**
```php
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    //   ‌     ‌:
    if ( 'toplevel_page_wpland-plugin-template' !== $hook ) {
        return;
    }

    wp_enqueue_style(
        'wpland-plugin-template-admin',
        plugins_url( 'assets/css/admin.css', WPLAND_PT_FILE ),
        array(),
        WPLAND_PT_VERSION //  false →  cache busting
    );

    wp_enqueue_script(
        'wpland-plugin-template-admin',
        plugins_url( 'assets/js/admin.js', WPLAND_PT_FILE ),
        array( 'jquery' ),
        WPLAND_PT_VERSION,
        true //  footer
    );

    //    JS: wp_add_inline_script ‌ wp_localize_script  ‌ echo .
    wp_add_inline_script(
        'wpland-plugin-template-admin',
        'window.htwPtData = ' . wp_json_encode(
            array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'wpland_pt_ajax' ),
            )
        ) . ';',
        'before'
    );
} );
```

** :**
- version       ( `false`   hardcode)  cache busting.
- asset    ‌    ( `$hook`)    .
- CSS/JS    `wp_add_inline_style()` / `wp_add_inline_script()`    echo .
- **`wp_localize_script()`     ** (     ).    : `wp_add_inline_script()`  `wp_json_encode()`  ‌  **`wp_interactivity_state()`** (state )  `wp_interactivity_data_wp_context()` (context  )  script module ‌ module  state .
- ‌  `blocks/<name>/`    `npm run build`  `build/`  ‌  ‌  `block.json` (`render`, `viewScriptModule`)   echo .

---

## 7)  AJAX  REST API

**AJAX:**
```php
add_action( 'wp_ajax_wpland_pt_save', 'wpland_pt_ajax_save' );

function wpland_pt_ajax_save() {
    check_ajax_referer( 'wpland_pt_ajax', 'nonce' ); // nonce
    if ( ! current_user_can( 'manage_options' ) ) {   // capability
        wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
    }

    $value = isset( $_POST['value'] )
        ? sanitize_text_field( wp_unslash( $_POST['value'] ) )
        : '';

    // ...  ...

    wp_send_json_success( array( 'saved' => true ) ); //  die/echo 
}
```

**REST API** —  route  `permission_callback`   :
```php
register_rest_route( 'wpland-pt/v1', '/invoice', array(
    'methods'             => 'POST',
    'callback'            => 'wpland_pt_rest_create',
    'permission_callback' => function () {
        return current_user_can( 'manage_options' );
    },
    'args'                => array(
        'amount' => array(
            'required'          => true,
            'sanitize_callback' => 'absint',
            'validate_callback' => function ( $v ) { return $v > 0; },
        ),
    ),
) );
```

-  `'permission_callback' => '__return_true'`   .

**Abilities API ( 6.9+)** —  ability ‌  route REST    ‌  ‌:
```php
wp_register_ability(
    'wpland-plugin-template/site-info',
    array(
        'label'               => __( 'Get site info', 'wpland-plugin-template' ),
        'description'         => __( 'Read-only site information.', 'wpland-plugin-template' ),
        'category'            => 'wpland-plugin-template', //   wp_abilities_api_categories_init  
        'output_schema'       => array( 'type' => 'object' ),
        'execute_callback'    => array( $this, 'execute_site_info' ),
        'permission_callback' => function () {
            return current_user_can( 'manage_options' ); //   __return_true
        },
        'meta'                => array(
            'show_in_rest' => true,
            'mcp'          => array( 'public' => true ),
            'annotations'  => array(
                'readonly'    => true,
                'destructive' => false,
                'idempotent'  => true,
            ),
        ),
    )
);
```
- `permission_callback`   capability   ability  **‌   ‌**       ‌ `Services/`   capability  ‌.
- `input_schema` / `output_schema`    (JSON Schema)     REST sanitize/validate   `meta.annotations`    (`readonly` / `destructive` / `idempotent`).
-    `wp_abilities_api_init`   guard `function_exists( 'wp_register_ability' )` `show_in_rest`  `mcp.public`          ‌   .
-  action  : `wp_ajax_` ( )  `wp_ajax_nopriv_` ().   nopriv     .

---

## 8)     — Error Handling

`die`/`exit`   = .   graceful .

**❌ :**
```php
if ( ! $invoice ) {
    die( 'Invoice not found' );
}
```

**✅ :**
```php
if ( ! $invoice ) {
    return new WP_Error(
        'invoice_not_found',
        __( 'Invoice not found.', 'wpland-plugin-template' )
    );
}
//   context :
if ( ! $invoice ) {
    wp_admin_notice( __( 'Invoice not found.', 'wpland-plugin-template' ), array( 'type' => 'error' ) );
    return;
}
```

** :**
-   ‌  `WP_Error`    `is_wp_error()`   .
- `try/catch`      exception  (I/O parse API ).
-  debug  `error_log()`    `var_dump`/`print_r`  .      production  .
- `exit`       : () ABSPATH guard () `WP_UNINSTALL_PLUGIN` guard  `uninstall.php` () redirect  `wp_safe_redirect()`   `exit;`   ()  AJAX  `wp_send_json_*` ()       ( +    `exit;`).

```php
wp_safe_redirect( admin_url( 'admin.php?page=wpland-plugin-template' ) );
exit; //  exit    
```

  (  nonce + capability   ):
```php
header( 'Content-Type: application/octet-stream' );
header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '"' );
readfile( $safe_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
exit; //      
```

---

## 9) ‌   File I/O

**HTTP ** —  HTTP API   cURL/`file_get_contents` :
```php
$response = wp_remote_get( $url, array( 'timeout' => 15 ) );
if ( is_wp_error( $response ) ) {
    return $response;
}
$code = wp_remote_retrieve_response_code( $response );
$body = wp_remote_retrieve_body( $response );
```

**File I/O** —  `WP_Filesystem`    `fopen`/`fwrite`     sanitize   path traversal  :
```php
$filename = sanitize_file_name( $user_input ); //   ../
```
-         .
-    `wp_handle_upload()`     (`wp_check_filetype`).

---

## 10)   — Naming & i18n

**Prefix **  ‌  global    collision:
-  ‌ ‌ option keys meta keys hook  global.
-    `wpland_pt_` ( option hook transient  shortcode) `WPLAND_PT_` ()  `wpland-pt-` ( CSS  handle) . ‌  **namespace** PSR-4 (`WPLand\PluginTemplate\…`)  `src/`          =  .

** ** —    .      literal   i18n   text domain    slug.    `src/Text.php`   literal   `__()` .   `esc_html( Text::…->text() )` .    `languages/{slug}-locale catalogs.po` :
```php
__( 'Save', 'wpland-plugin-template' );
esc_html_e( 'Settings', 'wpland-plugin-template' );
// text domain  literal  .
```
```php
//   init (     6.7  ‌):
add_action( 'init', function () {
    load_plugin_textdomain( 'wpland-plugin-template', false, dirname( plugin_basename( WPLAND_PT_FILE ) ) . '/languages' );
} );
```

**Hook**:  /‌ prefix‌     return ‌ side effect.

---

## 11)   ‌ ‌ 

  ( :    ‌ `<slug>/`  `docs/` `data/` `design/` `research/` `scripts/` `dev/`  ‌    zip ‌):

```
my-plugin/                  # ‌  = 
├── my-plugin/              #   (  = slug = ‌ zip)
│   ├── my-plugin.php       #  + ABSPATH + ‌ WPLAND_*_FILE = __FILE__
│   ├── bootstrap/app.php   #  WPLand Core
│   ├── hooks/early/        #  HPOS    
│   ├── pages/  routes/     #    ‌ REST
│   ├── app/  src/          #      Text.php
│   ├── crons/  database/migrations/   # WPLand Core ‌ php   ‌ ( index.php)
│   ├── assets/             #   wpland-core-vuejs  CSS ‌
│   ├── uninstall.php  readme.txt  AI-GUIDE.md  languages/  index.php
│   └── development/        #    zip 
├── docs/  data/  design/  research/  scripts/  dev/
├── .release.yml            # plugin_dir: my-plugin
└── AGENTS.md  CLAUDE.md  .cursor/rules/
```

**:**
-  ‌    ‌  WPLand Core    `glob('*.php')`  **‌**  `index.php`   `<?php // Silence is golden.` . `crons/`  `database/migrations/`  : `index.html`  `.htaccess`  `index.php` ‌ ‌ cron  migration  ‌.  `StructureTest`     ‌.
-  `Update URI: https://wpland.org`   .
- ‌       :
  ```php
  define( 'WPLAND_PT_VERSION', '1.0.0' );
  define( 'WPLAND_PT_FILE', __FILE__ );
  define( 'WPLAND_PT_DIR', plugin_dir_path( __FILE__ ) );
  define( 'WPLAND_PT_URL', plugin_dir_url( __FILE__ ) );
  ```
- autoload   WPLand Core  `bootstrap/app.php`  ‌ (`App` → `app/`  → `src/`). Composer   PHPStan  PHPUnit   `vendor/`  zip ‌.
- `uninstall.php`  guard  :
  ```php
  <?php
  defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
  ```
- Activation/Deactivation   .    WPLand Core  `database/migrations`  ‌       .

---

## 12)   — WPCS & Formatting

-     ~    (    `phpcs.xml.dist`    ‌).      /‌ refactor .
- indent  **tab** ( )  space.
- Yoda conditions  : `if ( 'paid' === $status )`.
-  / docblock   (`@param`, `@return`).
-     single-responsibility       .
-  warning/notice  PHP   (isset/null coalescing     ).

**PHPCS** —        ( ‌    `composer.json` ):
```bash
composer install
composer phpcs      # = phpcs  ( phpcs.xml.dist ‌)
composer phpcbf     #    ‌
composer phpstan
composer test
```

`phpcs.xml.dist` ( ‌   ‌ ):
```xml
<?xml version="1.0"?>
<ruleset name="WPLand Plugin Template">
    <rule ref="WordPress-Extra" />
    <rule ref="WordPress-Docs" />
    <rule ref="PHPCompatibilityWP" />
    <config name="minimum_wp_version" value="6.8" />
    <config name="testVersion" value="8.1-" />
    <arg name="extensions" value="php" />
    <exclude-pattern>*/vendor/*</exclude-pattern>
    <exclude-pattern>*/node_modules/*</exclude-pattern>
</ruleset>
```
( WPCS 3   `minimum_wp_version`    `minimum_supported_wp_version`  .)

---

## 13) ‌     (Definition of Done)

   commit/release ‌  ✅ :

- [ ]  `$_POST/$_GET/$_REQUEST/$_SERVER`  `wp_unslash` + sanitize .
- [ ]  `echo`/`print`  escape  context .
- [ ]       `$wpdb->prepare()`  .
- [ ]   PHP ABSPATH guard  (`uninstall.php`: guard `WP_UNINSTALL_PLUGIN`).
- [ ]  action   nonce   `current_user_can()` .
- [ ]  `die`/`exit`   (  : ABSPATH WP_UNINSTALL_PLUGIN   `wp_safe_redirect`   `wp_send_json_*`    ).
- [ ] ‌ CSS/JS  `wp_enqueue_*`    echo    JS  `wp_add_inline_script` / `wp_interactivity_state` ( `wp_localize_script`).
- [ ] ‌ route  REST  ‌ Ability  `permission_callback` ‌ (/    ).
- [ ] `readme.txt` `uninstall.php`  `index.php` (silence)  ‌     ( `build/`   `npm run build`) .
- [ ] ‌        i18n‌  ‌  slug . `languages/{slug}.pot` ‌ . `Plugin-Version`  `AI-GUIDE.md`    .
- [ ] ‌ ‌ global (//hook/option) prefix  ‌  `src/`  namespace PSR-4.
- [ ] `composer phpcs` (WordPress-Extra + WordPress-Docs + PHPCompatibilityWP `testVersion 8.1-` `minimum_wp_version 6.8`)  error   warning  ‌ `composer phpstan`  `composer test`  .
- [ ]        warning/notice  PHP.
- [ ]  API key / secret   hardcode  ( option/constant  ) ‌ AI   AI Client   feature-detect  ‌ .
- [ ] `npm run build`  ‌  Plugin Check  CI  .

---

##     

 AI          :
1. **‌‌ ** (SQL Injection, XSS, nonce/capability, ABSPATH) — .
2. ** ** (enqueue, readme.txt/index.php, i18n) — .
3. **  ** (die/exit, error handling,  , WPCS warnings) — .

   **‌**   patch           ‌ ‌         .
