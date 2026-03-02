<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Katalog Jasa Digital</title>
    <meta name="description" content="Sistem Manajemen Katalog Jasa Digital">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-2xl font-bold text-gray-900">Katalog Jasa Digital</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Katalog Layanan Digital</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">

            <!-- Form Section (Left / Top) -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                    <h2 id="formTitle" class="text-lg font-semibold text-gray-900 mb-4">Tambah Layanan Baru</h2>

                    <form id="serviceForm" class="space-y-4">
                        <input type="hidden" id="serviceId" value="">

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan nama layanan">
                            <p id="error-name" class="text-red-500 text-xs mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span
                                    class="text-red-500">*</span></label>
                            <select id="category" name="category" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Kategori</option>
                                <option value="Web Dev">Web Dev</option>
                                <option value="Mobile App">Mobile App</option>
                                <option value="UI/UX">UI/UX</option>
                                <option value="Template">Template</option>
                            </select>
                            <p id="error-category" class="text-red-500 text-xs mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="price" name="price" required min="0"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan harga">
                            <p id="error-price" class="text-red-500 text-xs mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status <span
                                    class="text-red-500">*</span></label>
                            <select id="is_active" name="is_active" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                            <p id="error-is_active" class="text-red-500 text-xs mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="description"
                                class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea id="description" name="description" rows="3"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan deskripsi layanan"></textarea>
                            <p id="error-description" class="text-red-500 text-xs mt-1 hidden"></p>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" id="btnSubmit"
                                class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Simpan
                            </button>
                            <button type="button" id="btnCancel" onclick="resetForm()"
                                class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 hidden">
                                Batal
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Table Section (Right / Bottom) -->
            <div class="w-full">
                <div class="bg-white rounded-lg shadow">

                    <!-- Search & Sort -->
                    <div class="p-4 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="flex-1">
                                <input type="text" id="searchInput"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Cari layanan...">
                            </div>
                            <div class="flex gap-2">
                                <select id="sortField"
                                    class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="id">Urutkan: Default</option>
                                    <option value="name">Nama</option>
                                    <option value="category">Kategori</option>
                                    <option value="price">Harga</option>
                                    <option value="is_active">Status</option>
                                </select>
                                <select id="sortOrder"
                                    class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="DESC">Terbaru</option>
                                    <option value="ASC">Terlama</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">Nama Layanan</th>
                                    <th class="px-4 py-3">Kategori</th>
                                    <th class="px-4 py-3">Harga</th>
                                    <th class="px-4 py-3">Deskripsi</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="serviceTableBody" class="divide-y divide-gray-200">
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Data count -->
                    <div class="p-4 border-t border-gray-200">
                        <p id="dataCount" class="text-sm text-gray-500">Total: 0 layanan</p>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <script {csp-script-nonce}>
        const API_URL = '<?= base_url("api/services") ?>';

        let debounceTimer;

        // Load data on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadServices();

            document.getElementById('searchInput').addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => loadServices(), 300);
            });

            document.getElementById('sortField').addEventListener('change', () => loadServices());
            document.getElementById('sortOrder').addEventListener('change', () => loadServices());

            document.getElementById('serviceForm').addEventListener('submit', handleSubmit);
        });

        // Fetch and display services
        async function loadServices() {
            const search = document.getElementById('searchInput').value;
            const sort = document.getElementById('sortField').value;
            const order = document.getElementById('sortOrder').value;

            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (sort) params.append('sort', sort);
            if (order) params.append('order', order);

            try {
                const response = await fetch(`${API_URL}?${params.toString()}`);
                const result = await response.json();

                if (result.status === 'success') {
                    renderTable(result.data);
                }
            } catch (error) {
                console.error('Error loading services:', error);
                alert('Gagal memuat data layanan.');
            }
        }

        // Render table rows
        function renderTable(services) {
            const tbody = document.getElementById('serviceTableBody');
            const countEl = document.getElementById('dataCount');

            if (services.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">Tidak ada data ditemukan.</td>
                    </tr>`;
                countEl.textContent = 'Total: 0 layanan';
                return;
            }

            tbody.innerHTML = services.map(service => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(service.name)}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHtml(service.category)}</td>
                    <td class="px-4 py-3 text-gray-600">Rp ${formatPrice(service.price)}</td>
                    <td class="px-4 py-3 text-gray-500 max-w-xs truncate">${escapeHtml(service.description || '-')}</td>
                    <td class="px-4 py-3 text-center">
                        <button onclick="toggleStatus(${service.id})"
                            class="inline-block px-2 py-1 text-xs font-medium rounded-full cursor-pointer ${service.is_active == 1
                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                }">
                            ${service.is_active == 1 ? 'Aktif' : 'Tidak Aktif'}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='editService(${JSON.stringify(service)})'
                                class="text-blue-600 hover:text-blue-800 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50">
                                Edit
                            </button>
                            <button onclick="deleteService(${service.id}, '${escapeHtml(service.name)}')"
                                class="text-red-600 hover:text-red-800 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            countEl.textContent = `Total: ${services.length} layanan`;
        }

        // Handle form submit (Create / Update)
        async function handleSubmit(e) {
            e.preventDefault();
            clearErrors();

            const id = document.getElementById('serviceId').value;
            const data = {
                name: document.getElementById('name').value,
                category: document.getElementById('category').value,
                price: parseInt(document.getElementById('price').value) || 0,
                is_active: parseInt(document.getElementById('is_active').value),
                description: document.getElementById('description').value,
            };

            const url = id ? `${API_URL}/${id}` : API_URL;
            const method = id ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data),
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert(result.message);
                    resetForm();
                    loadServices();
                } else if (result.errors) {
                    showErrors(result.errors);
                    alert(result.message);
                }
            } catch (error) {
                console.error('Error saving service:', error);
                alert('Gagal menyimpan data.');
            }
        }

        // Fill form for editing
        function editService(service) {
            document.getElementById('serviceId').value = service.id;
            document.getElementById('name').value = service.name;
            document.getElementById('category').value = service.category;
            document.getElementById('price').value = service.price;
            document.getElementById('is_active').value = service.is_active;
            document.getElementById('description').value = service.description || '';

            document.getElementById('formTitle').textContent = 'Edit Layanan';
            document.getElementById('btnCancel').classList.remove('hidden');
            document.getElementById('btnSubmit').textContent = 'Perbarui';

            // Scroll to form on mobile
            document.getElementById('serviceForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Toggle service status
        async function toggleStatus(id) {
            try {
                const response = await fetch(`${API_URL}/${id}/toggle`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert(result.message);
                    loadServices();
                }
            } catch (error) {
                console.error('Error toggling status:', error);
                alert('Gagal mengubah status.');
            }
        }

        // Delete service
        async function deleteService(id, name) {
            if (!confirm(`Apakah Anda yakin ingin menghapus layanan "${name}"?`)) {
                return;
            }

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert(result.message);
                    loadServices();
                }
            } catch (error) {
                console.error('Error deleting service:', error);
                alert('Gagal menghapus data.');
            }
        }

        // Reset form to "Create" mode
        function resetForm() {
            document.getElementById('serviceForm').reset();
            document.getElementById('serviceId').value = '';
            document.getElementById('formTitle').textContent = 'Tambah Layanan Baru';
            document.getElementById('btnCancel').classList.add('hidden');
            document.getElementById('btnSubmit').textContent = 'Simpan';
            clearErrors();
        }

        // Show validation errors
        function showErrors(errors) {
            for (const [field, message] of Object.entries(errors)) {
                const errorEl = document.getElementById(`error-${field}`);
                if (errorEl) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                }
            }
        }

        // Clear validation errors
        function clearErrors() {
            document.querySelectorAll('[id^="error-"]').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
        }



        // Format price with dots (Indonesian format)
        function formatPrice(price) {
            return parseInt(price).toLocaleString('id-ID');
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

</body>

</html>