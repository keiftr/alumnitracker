function login(){

let user = document.getElementById("username").value
let pass = document.getElementById("password").value

if(user=="admin" && pass=="admin"){
window.location="dashboard.html"
}
else{
alert("Login gagal")
}

}


function tambahAlumni(){

let nama = document.getElementById("nama").value
let prodi = document.getElementById("prodi").value
let tahun = document.getElementById("tahun").value
let kota = document.getElementById("kota").value

let alumni = JSON.parse(localStorage.getItem("alumni")) || []

alumni.push({
nama,
prodi,
tahun,
kota
})

localStorage.setItem("alumni", JSON.stringify(alumni))

alert("Data tersimpan")

tampilkanAlumni()

}


function tampilkanAlumni(){

let alumni = JSON.parse(localStorage.getItem("alumni")) || []

let table = document.getElementById("dataAlumni")

if(!table) return

table.innerHTML=""

alumni.forEach(a => {

table.innerHTML += `
<tr>
<td>${a.nama}</td>
<td>${a.prodi}</td>
<td>${a.tahun}</td>
<td>${a.kota}</td>
</tr>
`

})

}


function loadDashboard(){

let alumni = JSON.parse(localStorage.getItem("alumni")) || []

document.getElementById("total").innerText = alumni.length

}


function simpanPelacakan(){

let data = {

nama: document.getElementById("namaPelacakan").value,
linkedin: document.getElementById("linkedin").value,
scholar: document.getElementById("scholar").value,
instansi: document.getElementById("instansi").value,
jabatan: document.getElementById("jabatan").value,
status: document.getElementById("status").value

}

let pelacakan = JSON.parse(localStorage.getItem("pelacakan")) || []

pelacakan.push(data)

localStorage.setItem("pelacakan", JSON.stringify(pelacakan))

alert("Data pelacakan tersimpan")

}