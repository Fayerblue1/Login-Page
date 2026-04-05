let name_country = "Egypt";//snake_case
const nameStudent = "Affan";//camelCase
let NameFruits = "Manggo";//PascalCase

// nameStudent = "Nauval";

console.log(nameStudent);

//Type Of dat In Javasript

//String
let name = "John Doe";//using double quotes
let city = 'New York';//using single quotes
let greeting = `hello, ${name}`;//using backticks

console.log(greeting);

let anak = 7;
if (anak < 12 && anak >= 1) {
    console.log("anak-anak");
} else if (anak >= 12 && anak <= 17){
    console.log("remaja");
} else if (anak > 17 && anak <=60){
    console.log("dewasa"); 
} else {
    console.log("Usia tidak valid")
}

let anggota = "dpr" ;
let belanjaan = 400;
if ( belanjaan > 500 && anggota == "vip" ){
    console.log("Discount 50%")
}else if (belanjaan > 500 && anggota == "biasa"){
    console.log("Discount 20%")
}else if (belanjaan >= 300 && belanjaan <= 499.999 && anggota === "vip"){
    console.log("Discount 15%")
}else if (belanjaan >= 300 && belanjaan <= 499.999 && anggota === "biasa"){
    console.log("Discount 10%")
}else if (belanjaan < 300 &&  belanjaan <= 0 && anggota != "biasa" && anggota != "vip"){
    console.log("Tidak ada Discount")
}else {
    console.log("Data tidak valid")
}



let nilai = "A";

switch (nilai) {
    case "A":
        console.log("Sangat baik")
        break;
    case "B":
        console.log("Baik")
        break;
    case "C":
        console.log("Cukup")
        break;    
    case "D":
        console.log("Kurang")
        break;    
    case "E":
        console.log("Sangat kurang")
        break;    

    default:
        console.log("Nilai Tidak Valid")
        break;
}
//loop
for(let i = 3;i <= 5; i++){
    console.log(`sekarang nomor ${i}`)
}

//while
let j = 1;
while(j <= 5 ){
    console.log(`while ke- ${j}`)
    j++
}

//do...while



//Function

function pertambahan(a, b){
    return a + b;
}
console.log(pertambahan(2,4))


//function declaration
function sapa(){
    console.log("Selamat Pagi")
}

sapa();


//function experession
const luasSegitiga = function (a,b) {
    console.log(1/2 * a * b);
}

luasSegitiga(9,8);


//luasLingkaran
function luasLingkaran(r){
    let phi = 3.14;
    return phi * r;
}

console.log(luasLingkaran(3.14,5/2))

//luasKubus
function luasKubus(s){
    return 6 * s ** 2
}

console.log(luasKubus(7))


//luasJajargenjang
const luasJajargenjang = function(a,t){
    console.log(a * t)
}

luasJajargenjang(5,10);


//luasPersegipanjang
let luasPersegipanjang = function(p,l){

    console.log(p * l);
}

luasPersegipanjang(10,20);


//arrowfaction
const PersegiPanjang = (p,l) => {
    return p * l ;
};

console.log(PersegiPanjang(20,20))

const Kubus = s => {
    return 6 * s ** 2;
};

console.log(Kubus(10));

const JajarGenjang = (a,t) => a * t;

console.log(JajarGenjang(10,10))

//object

let bio = {
    nama : "Prabowo",
    address : "Jakarta, Indonesia",
    age : 73, 
    school : "The American School",
    religion : "islam",
}



bio.gender = "male";
bio.jabatan = "presiden";
delete bio.jabatan;
console.log(bio.leght);



let buah = ["apel", "jeruk", "mangga", "Stroberi", "kelapa","jambu"];
console.log(buah.length); // 3


let hello = Document.getElementById("title")
judul.style.color = "red";