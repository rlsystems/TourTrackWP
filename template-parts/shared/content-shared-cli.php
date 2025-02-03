<?php
wp_enqueue_script('cli-form', get_template_directory_uri() . '/js/cli-form.js', array('jquery'), false, true);

$cli_text = get_field('cli_text', 'options');
$cli_secondary_text = get_field('cli_secondary_text', 'options');
?>


<!-- Terminal -->
<div class="nano-terminal-wrapper">
    <div class="nano-terminal">
        <div class="nano-terminal__top">
            Terminal
            <button class="copy-button" id="terminalCopyButton">
                <svg>
                    <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-content_copy"></use>
                </svg>
            </button>
        </div>
        <div class="nano-terminal__main" id="nanoTerminal">
        </div>
        <div id="terminalCopyNote" style="display: none;">Copied to clipboard</div>
    </div>
    <!-- Name -->
    <div class="nano-parameter">
        <div class="nano-parameter__title title-quaternary">Name your project</div>
        <input type="text" id="parameterName">
    </div>
    <!-- Additional -->
    <div class="nano-parameter" style="display: none;">
        <div class="nano-parameter__title title-quaternary">Solution Options</div>
        <div class="nano-parameter__grid">
            <div class="nano-parameter__checkbox">
                <input class="checkbox" type="checkbox" id="authCheckbox">
                <label for="authCheckbox">Include Social Logins</label>
            </div>
            <div class="nano-parameter__checkbox">
                <input class="checkbox" type="checkbox" id="unitCheckbox">
                <label for="unitCheckbox">Include Unit Tests</label>
            </div>
        </div>
    </div>
    <!-- Multi-Tenant -->
    <div class="nano-parameter">
        <div class="nano-parameter__title title-quaternary">Multi-Tenant Options</div>
        <div class="nano-parameter__grid">
            <button class="option-button alternate-button alternate-button--form mt-option active" value="mtm">
                <img src="<?php echo bloginfo('template_url') ?>/img/multi-tenant-per-db.png" alt="multi-tenant per-tenant database">
                <span>Multi-Tenant Per-Tenant DB</span>
            </button>
            <button class="option-button alternate-button alternate-button--form mt-option" value="mts">
                <img src="<?php echo bloginfo('template_url') ?>/img/multi-tenant-single.png" alt="multi-tenant single database">
                <span>Multi-Tenant Single DB</span>
            </button>
            <button class="option-button alternate-button alternate-button--form mt-option" value="single">
                <img src="<?php echo bloginfo('template_url') ?>/img/single-tenant.png" alt="single-tenant">
                <span>Single Tenant</span>
            </button>
        </div>
    </div>
    <!-- Database Type -->
    <div class="nano-parameter" style="display: none;">
        <div class="nano-parameter__title title-quaternary">Database Type</div>
        <div class="nano-parameter__grid">
            <button class="option-button option-button--horizontal alternate-button alternate-button--form database-option active" value="sqlserver">
                <img src="<?php echo bloginfo('template_url') ?>/img/sqlserver-64.png">
                <span>SQL Server</span>
            </button>
            <button class="option-button option-button--horizontal alternate-button alternate-button--form database-option" value="mysql">
                <img src="<?php echo bloginfo('template_url') ?>/img/mysql-64.png">
                <span>MySQL</span>
            </button>
            <button class="option-button option-button--horizontal alternate-button alternate-button--form database-option" value="postgre">
                <img src="<?php echo bloginfo('template_url') ?>/img/postgre-64.png">
                <span>PostgreSQL</span>
            </button>
            <button class="option-button option-button--horizontal alternate-button alternate-button--form database-option" value="mongo">
                <img src="<?php echo bloginfo('template_url') ?>/img/mongo-64.png">
                <span>MongoDB</span>
            </button>
        </div>
    </div>

    <!-- UI Options -->
    <div class="nano-parameter mb-md">
        <div class="nano-parameter__title title-quaternary">UI Options</div>
        <div class="nano-parameter__grid">
            <button class="option-button option-button--horizontal alternate-button alternate-button--form ui-option active" value="spa">
                <img src="<?php echo bloginfo('template_url') ?>/img/vue-64.png">
                <div class="option-button__text">
                    <span>Vue 3</span>
                    <span class="sub-text">Single Page Application</span>
                </div>
            </button>
            <button class="option-button option-button--horizontal alternate-button alternate-button--form ui-option" value="spa">
                <img src="<?php echo bloginfo('template_url') ?>/img/react-64.png">
                <div class="option-button__text">
                    <span>React</span>
                    <span class="sub-text">Single Page Application</span>
                </div>
            </button>
            <button class="option-button option-button--horizontal alternate-button alternate-button--form ui-option" value="razor">
                <img src="<?php echo bloginfo('template_url') ?>/img/razor-new-64.png">
                <div class="option-button__text">
                    <span>MVC Razor</span>
                    <span class="sub-text">Server-Side Pages</span>
                </div>
            </button>
        </div>
    </div>
</div>