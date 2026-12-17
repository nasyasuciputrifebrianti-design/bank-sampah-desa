function tampilPesan() {
    alert("Selamat datang di Bank Sampah Desa Karangsalam!");
}

function cekLogin() {

    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    if (username == "" || password == "") {
        alert("Username dan password harus diisi!");
        return false;
    }

    alert("Data berhasil diisi!");
    return false;
}

