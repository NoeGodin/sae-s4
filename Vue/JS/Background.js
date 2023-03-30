var rndInt;

$(document).ready(function(){
    rndInt = randomIntFromInterval(1, 8);
    nouveauBackground(rndInt);
});

function nouveauBackground(valeur){
    document.body.style.backgroundImage = "url('../Vue/sources/decor("+ valeur +").jpg')";
}
function randomIntFromInterval(min, max) {
    return Math.floor(Math.random() * (max - min + 1) + min);
}