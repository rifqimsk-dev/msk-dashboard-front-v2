<div class="bg-white rounded shadow p-6 mb-6">
    <form id="filterForm" action="{{ route('viewProfiling') }}" method="get" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Tahun -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Tahun
            </label>
            <select
                id="filterYear"
                class="w-full border rounded px-3 py-2 text-sm"
                name="tahun"
            >
                <option value="">Semua Tahun</option>
                @for ($i=date('Y'); $i >= 2010; $i--)
                    <option {{ $tahun == $i ? "selected" : "" }} value="{{ encrypt($i) }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <!-- Bulan -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Bulan
            </label>
            <select
                id="filterMonth"
                class="w-full border rounded px-3 py-2 text-sm"
                name="bulan"
            >
                <option value="">Semua Bulan</option>
                @for ($m=1; $m<=12; $m++)
                    <option value="{{ encrypt($m) }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <!-- Kabupaten -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Kabupaten
            </label>
            <select
                id="filterKabupaten"
                class="w-full border rounded px-3 py-2 text-sm"
            >
                <option value="">Semua Kabupaten</option>
                <option value="bandung">Bandung</option>
                <option value="bogor">Bogor</option>
                <option value="bekasi">Bekasi</option>
            </select>
        </div>

        <!-- Dealer -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Dealer
            </label>
            <select
                id="filterDealer"
                class="w-full border rounded px-3 py-2 text-sm"
            >
                <option value="">Semua Dealer</option>
                <option value="dealer_a">Dealer A</option>
                <option value="dealer_b">Dealer B</option>
            </select>
        </div>

        <!-- Action -->
        <div class="flex items-end gap-2">
            <button
                type="submit"
                class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded text-sm w-full"
            >
                <i class="fas fa-search me-1"></i>
                Tampilkan
            </button>
        </div>
    </form>
</div>