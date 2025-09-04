function animate_header_onscroll() {
    const header = document.getElementById('header');

    if (window.scrollY > 0) {
        header.classList.add(
            "bg-white/5",              
            "backdrop-blur-lg",       
            "border", "border-white/10", 
            "shadow-lg"              
        );
    } else {
        header.classList.remove(
            "bg-white/5",
            "backdrop-blur-lg",
            "border", "border-white/30",
            "shadow-lg"
        );
    }
}

window.addEventListener('scroll', animate_header_onscroll);
