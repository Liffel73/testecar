
// Fix Double Icon - Remove ícones duplicados
jQuery(document).ready(function($) {
    $(".header-icon").not(":first").remove();
    console.log("✅ Fix double icon aplicado");
});
