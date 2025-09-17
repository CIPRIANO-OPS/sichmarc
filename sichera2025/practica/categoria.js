let productoCategorias = [{"id":1,"nombre":"Categoria 1","estado":true,"created_at":"2025-08-16T21:26:22.000000Z","updated_at":"2025-08-16T21:26:22.000000Z"},
    {"id":2,"nombre":"Categoria 2","estado":true,"created_at":"2025-08-16T21:26:59.000000Z","updated_at":"2025-08-16T21:26:59.000000Z"},
    {"id":3,"nombre":"Categoria 3","estado":true,"created_at":"2025-08-16T21:27:48.000000Z","updated_at":"2025-08-16T21:27:48.000000Z"},
    {"id":4,"nombre":"Categoria 4","estado":true,"created_at":"2025-08-21T13:59:22.000000Z","updated_at":"2025-08-21T13:59:22.000000Z"},
    {"id":5,"nombre":"Categoria 5","estado":true,"created_at":" 2025-08-21T13:59:59.000000Z","updated_at":"2025-08-21T13:59:59.000000Z"}
];
console.log(productoCategorias);

let comboProductoCategoria = document.getElementById("idproductoCategoria");
let dataProductoCategoria = productoCategorias.map((c) => {
    return `<option value = '${c.id}' > ${c.nombre}</option>`;
}   ).join("");
console.log(dataProductoCategoria);
comboProductoCategoria.innerHTML = dataProductoCategoria