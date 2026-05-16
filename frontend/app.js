function login(){
fetch("../backend/login.php",{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({
email:document.getElementById("email").value,
password:document.getElementById("password").value
})
})
.then(r=>r.json())
.then(data=>{
console.log(data);
alert(JSON.stringify(data));
});
}
function loadServices(){

fetch("../backend/getServices.php")

.then(r=>r.json())

.then(data=>{

document.getElementById("services").innerHTML =

data.map(s => `
<div>
    <h3>${s.name}</h3>

    <img src="../backend/uploads/${s.image}" width="200">

    <p>${s.description}</p>

    <p>${s.address}</p>

    <button onclick="deleteService(${s.id})">
    Delete
    </button>
</div>
`).join("");

});
}
function reserve(){

fetch("../backend/reservation.php",{

method:"POST",

headers:{
    "Content-Type":"application/json"
},

body:JSON.stringify({

    user_id:1,
    service_id:1,
    date:"2026-01-01"

})

})

.then(r=>r.json())

.then(data=>{
    alert(data.message);
});

}
function addService(){

let formData = new FormData();

formData.append("name", document.getElementById("name").value);
formData.append("type", document.getElementById("type").value);
formData.append("description", document.getElementById("description").value);
formData.append("address", document.getElementById("address").value);

formData.append(
    "image",
    document.getElementById("image").files[0]
);

fetch("../backend/addService.php",{
    method:"POST",
    body:formData
})
.then(r=>r.json())
.then(data=>{
    alert(data.message);
});
}
function deleteService(id){

fetch("../backend/deleteService.php",{
    method:"POST",

    headers:{
        "Content-Type":"application/json"
    },

    body:JSON.stringify({
        id:id
    })
})
.then(r=>r.json())
.then(data=>{
    alert(data.message);
    loadServices();
});
}
function loadProfile(id){

fetch("../backend/getProfile.php?id=" + id)

.then(r=>r.json())

.then(user=>{

document.getElementById("profile").innerHTML = `
    <p>ID: ${user.id}</p>
    <p>Name: ${user.name}</p>
    <p>Email: ${user.email}</p>
    <p>Role: ${user.role}</p>
`;

});
}
function loadStats(){

fetch("../backend/getStats.php")

.then(r=>r.json())

.then(data=>{

document.getElementById("stats").innerHTML = `
    <h3>Total Users: ${data.users}</h3>
    <h3>Total Services: ${data.services}</h3>
    <h3>Total Reservations: ${data.reservations}</h3>
    <h3>Accepted Reservations: ${data.accepted}</h3>
`;

});
}
function register(){

fetch("../backend/register.php",{

method:"POST",

headers:{
    "Content-Type":"application/json"
},

body:JSON.stringify({

    name:document.getElementById("name").value,

    email:document.getElementById("email").value,

    password:document.getElementById("password").value

})

})

.then(r=>r.json())

.then(data=>{
    alert(data.message);
});
}
function sendMessage(){

fetch("../backend/message.php",{

method:"POST",

headers:{
    "Content-Type":"application/json"
},

body:JSON.stringify({

    user_id:1,

    subject:document.getElementById("subject").value,

    content:document.getElementById("content").value

})

})

.then(r=>r.json())

.then(data=>{

    alert(data.message);

});
}
function loadMessages(){

fetch("../backend/getMessages.php")

.then(r=>r.json())

.then(data=>{

document.getElementById("messages").innerHTML =

data.map(m => `
<div style="border:1px solid black;padding:10px;margin:10px">

    <h3>${m.subject}</h3>

    <p>${m.content}</p>

    <small>User ID: ${m.user_id}</small>

</div>
`).join("");

});
}