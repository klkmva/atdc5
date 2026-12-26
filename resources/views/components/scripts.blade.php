@blaze

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/8.12.0/tinymce.min.js" integrity="sha512-RPAMHejsiLBMyQbIQgZhik/Ii0e0e44W/m3gBZL6YAP7vxECO3vyJ6iWdWJszH2XGTtcIWiBZZNlaYL/Caoh/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/he/1.2.0/he.min.js" integrity="sha512-PEsccDx9jqX6Dh4wZDCnWMaIO3gAaU0j46W//sSqQhUQxky6/eHZyeB3NrXD2xsyugAKd4KPiDANkcuoEa2JuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    const notifier = document.createElement('div');
    document.body.appendChild(notifier);
    notifier.className = "notifier";
    notifier.innerHTML = "";
    const duration = 2000;
    var zero;

    function copy(options, txt) {
        var content = '';
        const url = `/annonce/${options.type}/${options.id}`;
        const utf8Decoder = new TextDecoder("utf-8");
        fetch(url).then((response) => {
            if (response.ok) {
                const rstream = response.body;
                const reader = rstream.getReader();
                reader.read().then(function processText({
                    done,
                    value
                }) {
                    if (done) {
                        navigator.clipboard.writeText(content);
                        notify(txt);
                        return
                    }
                    const len = value.length;
                    content += utf8Decoder.decode(value);
                    return reader.read().then(processText);
                })
            }
        })
    }

    function notify(txt) {
        notifier.innerHTML = txt;
        zero = document.timeline.currentTime;
        requestAnimationFrame(animateup);
    }

    function animateup(timestamp) {
        const value = (timestamp - zero) / duration;
        if (value < 1) {
            notifier.style.opacity = value;
            requestAnimationFrame((t) => animateup(t));
        } else {
            notifier.style.opacity = 1;
            zero = document.timeline.currentTime;
            setTimeout(animatedn(zero), 1500);
        }
    }

    function animatedn(timestamp) {
        const value = 1 - ((timestamp - zero) / duration);
        if (value > 0) {
            notifier.style.opacity = value;
            requestAnimationFrame((t) => animatedn(t));
        } else {
            notifier.style.opacity = 0;
        }
    }
</script>
