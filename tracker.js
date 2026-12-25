(function(){

    const startTime = Date.now();

    window.addEventListener("beforeunload", () => {

        const payload = {
            page: location.pathname,
            duration: Date.now() - startTime,
            screen: screen.width + "x" + screen.height,
            referrer: document.referrer
        };

        navigator.sendBeacon(
            "/api/track.php",
            JSON.stringify(payload)
        );

    });
    
    document.addEventListener("click", (e) => {

    let el = e.target.closest("a,button");

    if(!el) return;

    fetch("/api/click.php", {

        method:"POST",

        headers:{
            "Content-Type":"application/json"
        },

        body:JSON.stringify({

            text:
            el.innerText.substring(0,100),

            href:
            el.href || "",

            page:
            location.pathname

        })

    });

});

})();