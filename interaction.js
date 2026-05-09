function dark(button){

    document.documentElement.classList.toggle("dark");

    if(document.documentElement.classList.contains("dark")){
        localStorage.setItem("theme", "dark");
        button.innerHTML = "الوضع النهاري";
    }
    else{
        localStorage.setItem("theme", "light");
        button.innerHTML = "الوضع الليلي";
    }
}

window.onload = function(){

    let button = document.getElementById("darkBtn");

    if(localStorage.getItem("theme") === "dark"){
        button.innerHTML = "الوضع النهاري";
    }
    else{
        button.innerHTML = "الوضع الليلي";
    }
}