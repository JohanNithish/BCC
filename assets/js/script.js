// document.querySelectorAll('.progress-done').forEach(progress => {
//     progress.style.width = progress.getAttribute('data-done') + '%';
//     progress.style.opacity = 1;
// }); 
function toggleMobileMenu() {
$(".wrapper").addClass("toggled");
}

function toggleSidebar() {
if ($(".wrapper").hasClass("toggled")) {
$(".wrapper").removeClass("toggled");
$(".sidebar-wrapper").unbind("hover");
} else {
$(".wrapper").addClass("toggled");
$(".sidebar-wrapper").hover(
function() {
$(".wrapper").addClass("sidebar-hovered");
},
function() {
$(".wrapper").removeClass("sidebar-hovered");
}
);
}
}
$(".action-btn").hover(
function () {
    $(this).find(".dropdown-list").stop(true, true).fadeToggle();
});

$(".mobile-toggle-menu").on("click", toggleMobileMenu);
$(".overlay").on("click", toggleSidebar);
$(".toggle-icon").on("click", toggleSidebar); 
 