// Cette fonction va permettre d'actualiser les citations avec un bouton et sans actualiser la page toute entiere
function getData(){
    //xhr = XMLHttpRequest
    var xhr = new XMLHttpRequest();
    xhr.open("GET","code.php",true);    // Ouvre la requête (méthode GET, URL vers le fichier PHP, asynchrone)

    xhr.onload = function() {
        if(xhr.status>=200 && xhr.status<300){
            document.getElementById("pcitation").innerHTML=xhr.responseText;
        } else {
            alert("Une erreur s'est produite lors de la récupération des données.")
        }
    }
    xhr.send();
}

