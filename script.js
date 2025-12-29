function ajax() {
    var req = new XMLHttpRequest();
    req.onreadystatechange = function () {
        if (req.readyState == 4 && req.status == 200) {
            document.getElementById('chatbox').innerHTML = req.responseText; //documento que esta enviando al div via id chatbox
        }
    }
    req.open('GET', 'chat.php', true);
    req.send();
}
//hace que se refresque la pagina cada segundo
setInterval(function () {
    ajax();
}, 1000);