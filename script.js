// Optional: You can add controls later if needed
console.log("Auto scrolling services running...");

window.onload=function(){

let form=document.querySelector(".contact-form");

form.style.opacity="0";
form.style.transform="translateY(40px)";

setTimeout(()=>{

form.style.transition="1s";
form.style.opacity="1";
form.style.transform="translateY(0px)";

},300);

}