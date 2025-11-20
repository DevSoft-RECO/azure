import './bootstrap';
import.meta.glob([
    '../images/**/*.{jpg,jpeg,png,svg,gif,webp,webm}',

]);
import Swal from 'sweetalert2';
window.Swal = Swal;






// Importar DataTables 2.x puro
//  import DataTable from 'datatables.net-dt';



// document.addEventListener('DOMContentLoaded', () => {
//     const tabla = new DataTable('#listamp-table', {
//         ajax: '/listasmp/data', // ruta que sí funciona
//         columns: [
//             { data: 'acciones', name: 'acciones', orderable: false, searchable: false },
//             { data: 'iddatos', name: 'iddatos' },
//             { data: 'nombre', name: 'nombre' },
//             { data: 'tipo_identificacion', name: 'tipo_identificacion' },
//             { data: 'registro', name: 'registro' },
//             { data: 'cui', name: 'cui' },
//             { data: 'pasaporte', name: 'pasaporte' },
//             { data: 'lugar_origen', name: 'lugar_origen' },
//             { data: 'fecha_respuesta', name: 'fecha_respuesta' },
//             { data: 'nit', name: 'nit' },
//             { data: 'fecha_of', name: 'fecha_of' },
//             { data: 'fiscalia', name: 'fiscalia' },
//             { data: 'oficio', name: 'oficio' },
//             { data: 'tipo_p', name: 'tipo_p' },
//             { data: 'fecha_cooperativa', name: 'fecha_cooperativa' },
//             { data: 'fecha_cumplimiento', name: 'fecha_cumplimiento' }
//         ],
//         order: [[0, 'asc']],
//         responsive: true,
//         language: { url: '/js/es-ES.json' }
//     });
// });





