<x-app-layout> <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Custom CRUD Mahasiswa (REST API)') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> <!-- FORM INPUT / EDIT -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-medium text-gray-900 mb-4" id="form-title">Tambah Mahasiswa Baru</h3>
                    <form id="mahasiswa-form" class="space-y-4"> <input type="hidden" id="mahasiswa-id">
                        <div> <label class="block text-sm font-medium text-gray-700">NIM</label> <input type="text"
                                id="nim"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required> </div>
                        <div> <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label> <input
                                type="text" id="nama"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required> </div>
                        <div> <label class="block text-sm font-medium text-gray-700">Jurusan</label> <input type="text"
                                id="jurusan"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required> </div>
                        <div> <label class="block text-sm font-medium text-gray-700">Email</label> <input type="email"
                                id="email"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required> </div>
                        <div class="flex items-center gap-4"> <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Simpan Data </button> <button type="button" id="btn-cancel"
                                class="hidden inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition ease-in-out duration-150">
                                Batal </button> </div>
                    </form>
                </div>
            </div> <!-- TABEL DATA MAHASISWA -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">NIM</th>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Jurusan</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="mahasiswa-table-body"> <!-- Data akan dimuat via Fetch API -->
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-400">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> <!-- LOGIKA FETCH API -->
    <script>         const apiUrl = '/api/mahasiswa'; const tableBody = document.getElementById('mahasiswa-table-body'); const form = document.getElementById('mahasiswa-form'); const formTitle = document.getElementById('form-title'); const btnCancel = document.getElementById('btn-cancel');          // Load data saat halaman pertama kali dibuka         document.addEventListener('DOMContentLoaded', loadMahasiswa);          // FUNGSI READ: Mengambil data dari API         async function loadMahasiswa() {             try {                 const response = await fetch(apiUrl);                 const result = await response.json();                                  tableBody.innerHTML = '';                                  if (result.data.length === 0) {                     tableBody.innerHTML = `<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data mahasiswa.</td></tr>`;                     return;                 }                  result.data.forEach(mhs => {                     const row = `                         <tr class="bg-white border-b hover:bg-gray-50">                             <td class="px-6 py-4 font-medium text-gray-900">${mhs.nim}</td>                             <td class="px-6 py-4">${mhs.nama}</td>                             <td class="px-6 py-4">${mhs.jurusan}</td>                             <td class="px-6 py-4">${mhs.email}</td>                             <td class="px-6 py-4 text-center space-x-2">                                 <button onclick="editMahasiswa(${mhs.id})" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</button>                                 <button onclick="deleteMahasiswa(${mhs.id})" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>                             </td>                         </tr>                     `;                     tableBody.insertAdjacentHTML('beforeend', row);                 });             } catch (error) {                 console.error('Error fetching data:', error);                 tableBody.innerHTML = `<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">Gagal memuat data dari server.</td></tr>`;             }         }          // FUNGSI CREATE & UPDATE: Submit Form         form.addEventListener('submit', async (e) => {             e.preventDefault();              const id = document.getElementById('mahasiswa-id').value;             const data = {                 nim: document.getElementById('nim').value,                 nama: document.getElementById('nama').value,                 jurusan: document.getElementById('jurusan').value,                 email: document.getElementById('email').value             };              const isEdit = id !== '';             const method = isEdit ? 'PUT' : 'POST';             const url = isEdit ? `${apiUrl}/${id}` : apiUrl;              try {                 const response = await fetch(url, {                     method: method,                     headers: {                         'Content-Type': 'application/json',                         'Accept': 'application/json'                     },                     body: JSON.stringify(data)                 });                  const result = await response.json();                  if (result.success) {                     alert(result.message);                     resetForm();                     loadMahasiswa();                 } else {                     alert('Error: ' + JSON.stringify(result.errors));                 }             } catch (error) {                 console.error('Error saving data:', error);             }         });          // FUNGSI UBAH MODE KE EDIT: Mengambil data satu id ke dalam form         async function editMahasiswa(id) {             try {                 const response = await fetch(`${apiUrl}/${id}`);                 const result = await response.json();                  if (result.success) {                     document.getElementById('mahasiswa-id').value = result.data.id;                     document.getElementById('nim').value = result.data.nim;                     document.getElementById('nama').value = result.data.nama;                     document.getElementById('jurusan').value = result.data.jurusan;                     document.getElementById('email').value = result.data.email;                      formTitle.innerText = "Edit Data Mahasiswa";                     btnCancel.classList.remove('hidden');                 }             } catch (error) {                 console.error('Error fetching detail data:', error);             }         }          // FUNGSI DELETE: Menghapus data berdasarkan ID         async function deleteMahasiswa(id) {             if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {                 try {                     const response = await fetch(`${apiUrl}/${id}`, {                         method: 'DELETE',                         headers: {                             'Accept': 'application/json'                         }                     });                     const result = await response.json();                      if (result.success) {                         alert(result.message);                         loadMahasiswa();                     }                 } catch (error) {                     console.error('Error deleting data:', error);                 }             }         }          // FUNGSI RESET FORM         function resetForm() {             form.reset();             document.getElementById('mahasiswa-id').value = '';             formTitle.innerText = "Tambah Mahasiswa Baru";             btnCancel.classList.add('hidden');         }          btnCancel.addEventListener('click', resetForm);     </script>
</x-app-layout>