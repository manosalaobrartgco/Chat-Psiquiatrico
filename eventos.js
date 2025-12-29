let desplegado = false;
const contenedor = document.getElementById("contenedor");

function Abrir() {
  contenedor.style.left = "0px";
}
function Cerrar() {
  contenedor.style.left = "-300px";
}
function Manejo_lateral() {
  if (desplegado) {
    Cerrar();
    desplegado = false;
  } else {
    Abrir();
    desplegado = true;
  }
}

document.addEventListener("click", function (e) {
  const CLICK = e.target;
  switch (CLICK.id) {
    case "app":
      Manejo_lateral();
      break;

    default:
      if (CLICK.id) {
        console.log("tiene el id: " + CLICK.id);
      } else if (CLICK.className) {
        console.log("tiene el clase: " + CLICK.className);
      } else if (CLICK.tagName) {
        console.log("tiene el tagName: " + CLICK.tagName);
      }
      break;
  }
});
