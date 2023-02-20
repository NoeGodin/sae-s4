var rndInt;

$(document).ready(function(){
    rndInt = randomIntFromInterval(1, 8);
    nouveauBackground(rndInt);
});

function nouveauBackground(valeur){
    document.body.style.backgroundImage = "url('../sources/decor("+ valeur +").jpg')";
}
function randomIntFromInterval(min, max) { // min and max included
    return Math.floor(Math.random() * (max - min + 1) + min);
}