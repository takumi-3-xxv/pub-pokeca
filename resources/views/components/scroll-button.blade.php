<button type="button" id="scroll_button">^</button>
<script>
    const scroll_button = document.getElementById("scroll_button");

    scroll_button.addEventListener("click", function(){
        window.scroll({
            top: 0,
            behavior: "smooth",
        });
    });
    scroll_button.addEventListener("mouseover", function(){
        scroll_button.style.opacity = '100%';
    });
    scroll_button.addEventListener("mouseleave", function(){
        scroll_button.style.opacity = '85%';
    });

    window.addEventListener('scroll', function(){
        if(window.scrollY > 1000)
        {
            scroll_button.style.display = 'block';
            scroll_button.style.opacity = '85%';
        }
        if(window.scrollY < 800)
        {
            scroll_button.style.display = 'none';
            scroll_button.style.opacity = '0';
        }
    });
</script>
