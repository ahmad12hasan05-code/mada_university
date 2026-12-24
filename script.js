let head = document.createElement("h1");
head.textContent = "ahmad";
head.style.color = "blue";
document.body.append(head);
console.log( "%cred" , "color : red; font-size : 40px");
console.group("g1");
console.log("ahmad");
console.log("jamal");
console.group("g2");
console.log("emad");
console.groupEnd();
console.groupEnd();
console.table([
    "ahmad","jamal","ali"
]);

let titleName = "elzero" , decName = "elzero web school", timeWeb = "25/10";
let card = `
<div> 
<h3> ${titleName} </h3>
<p> ${decName} </p>
<span> ${timeWeb} </span>
</div>
 `
document.log(card);