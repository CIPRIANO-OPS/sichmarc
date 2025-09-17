let clientes =[{"id":1,"nombre":"jesu","apellido":"samora","celular":null,"telefono":"56362","fecha_nac":"2023-07-26","correo":"samora@gmail.com","direccion":"ayacucho","created_at":"2025-08-16T21:24:22.000000Z","updated_at":"2025-08-16T21:24:22.000000Z"},
    {"id":2,"nombre":"bernardo","apellido":"julio","celular":"5465548","telefono":"86656","fecha_nac":"2021-06-11","correo":"berna@gmail.com","direccion":"ayacucho","created_at":"2025-08-16T21:24:59.000000Z","updated_at":"2025-08-16T21:24:59.000000Z"},
    {"id":3,"nombre":"bernardo","apellido":"julio","celular":"8466","telefono":"6545645","fecha_nac":"1995-07-12","correo":"berrocal@gmail.com","direccion":"ayacucho","created_at":"2025-08-16T21:25:48.000000Z","updated_at":"2025-08-16T21:25:48.000000Z"},
    {"id":4,"nombre":"jose","apellido":"marmolejo","celular":"5623298952","telefono":"485487962","fecha_nac":"1994-06-15","correo":"jose@gmail.com","direccion":"curipata","created_at":"2025-08-21T13:57:22.000000Z","updated_at":"2025-08-21T13:57:22.000000Z"},
    {"id":5,"nombre":"deysi","apellido":"tenorio","celular":"596326596","telefono":"56485448","fecha_nac":"1999-12-02","correo":"deysi@gmail.com","direccion":"totora","created_at":"2025-08-21T13:58:13.000000Z","updated_at":"2025-08-21T13:58:13.000000Z"}
];
console.log(clientes);
let combo = document.getElementById("idcliente");
let data = clientes.map((c) => {
    return `<option value="${c.id}">${c.nombre} ${c.apellido} ${c.direccion}</option>`;
}).join("");
console.log(data);
combo.innerHTML = data



