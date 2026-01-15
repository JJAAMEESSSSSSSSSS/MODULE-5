<style>
    body {
        background: #eef1f7;
        font-family: "Segoe UI", Tahoma, sans-serif;
    }
    .card-table {
        max-width: 1000px;
        margin: 40px auto;
        background: #1e1e2f;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 25px 45px rgba(0,0,0,.35);
        color: #ffffff;
    }
    .card-header {
        display: grid;
        grid-template-columns: 1fr 2fr;
    }
    .card-header div {
        padding: 20px;
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .header-left {
        background: #2b2f42;
    }
    .header-right {
        background: linear-gradient(135deg, #ff7a18, #ffb347);
    }
    .card-row {
        display: grid;
        grid-template-columns: 1fr 2fr;
        border-top: 1px solid rgba(255,255,255,0.08);
    }
    code {
        background: rgba(0,0,0,0.45);
        padding: 6px 10px;
        border-radius: 6px;
        display: inline-block;
        font-family: Consolas, monospace;
        font-size: 14px;
        color: #ffd479;
    }
</style>
<div class="card-table">
    <div class="card-header">
        <div class="header-left">PHP Built-in Function</div>
        <div class="header-right">Example at Output</div>
    </div>
    <div class="card-row">
        <div>strtolower()</div>
        <div>
            <code>echo strtolower("HOLY ANGEL UNIVERSITY");</code><br>
            output: holy angel university
        </div>
    </div>
    <div class="card-row">
        <div>strtoupper()</div>
        <div>
            <code>echo strtoupper("Holy Angel University");</code><br>
            output: HOLY ANGEL UNIVERSITY
        </div>
    </div>
    <div class="card-row">
        <div>strlen()</div>
        <div>
            <code>echo strlen("Steven James San Diego");</code><br>
            output: 21
        </div>
    </div>
    <div class="card-row">
        <div>str_word_count()</div>
        <div>
            <code>echo str_word_count("Ang Buhay ay weather weather lang");</code><br>
            output: 6
        </div>
    </div>
    <div class="card-row">
        <div>str_replace()</div>
        <div>
            <code>echo str_replace("pogi", "gwapo", "gwapo and mga SANDIEGO");</code><br>
            output: pogi and mga SANDIEGO
        </div>
    </div>
    <div class="card-row">
        <div>trim()</div>
        <div>
            <code>echo trim("  Hotdog ang favorite food ni timbol ng wd 202  ");</code><br>
            output: Hotdog ang favorite food ni timbol ng wd 202
        </div>
    </div>
    <div class="card-row">
        <div>explode()</div>
        <div>
            <code>$arr = explode(",", "redhorse,alfonso,redlabel");</code><br>
            output: Array of values
        </div>
    </div>
    <div class="card-row">
        <div>implode()</div>
        <div>
            <code>echo implode(" - ", ["yalult","blackcurrant","mint"]);</code><br>
            output: yalult - blackcurrant - mint
        </div>
    </div>
    <div class="card-row">
        <div>substr()</div>
        <div>
            <code>echo substr("timbol", 1);</code><br>
            output:imbol
        </div>
    </div>
    <div class="card-row">
        <div>htmlspecialchars()</div>
        <div>
            <code>echo htmlspecialchars("<b>pogisijames</b>");
</code><br>
            output: &lt;b&gt;pogisijames&lt;/b&gt;
        </div>
    </div>
    <div class="card-row">
        <div>password_hash()</div>
        <div>
            <code>password_hash("mypassword", PASSWORD_DEFAULT);</code><br>
            output: Secure hashed string
        </div>
    </div>
    <div class="card-row">
        <div>filter_var()</div>
        <div>
            <code>filter_var("sgsandiego@student.hau.edu.ph", FILTER_VALIDATE_EMAIL);</code><br>
            output: Valid email
        </div>
    </div>
</div>
