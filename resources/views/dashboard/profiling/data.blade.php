<!-- GRID -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-6">
    <!-- UNIT ENTRY -->
    <div class="md:col-span-3 bg-white rounded shadow p-6">
        <h2 class="font-semibold text-gray-600">Unit Entry</h2>
        <p class="text-sm text-gray-500 mb-4">Jumlah sebesar TOJ 1:1</p>

        <!-- Skeleton -->
        <div id="unitEntrySkeleton" class="space-y-3">
            <!-- Value -->
            <div
                class="h-8 w-32 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>

            <!-- Trend -->
            <div
                class="h-4 w-20 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>

            <!-- Comparison -->
            <div
                class="h-4 w-40 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>
        </div>

        <!-- CONTENT ASLI -->
        <div id="unitEntryContent" class="hidden space-y-2">
            <div class="flex items-end gap-3">
                <!-- Value -->
                <p id="unitEntryValue" class="text-3xl font-bold">-</p>

                <!-- Trend -->
                <div id="unitEntryTrend" class="flex items-center gap-1 text-green-600 text-sm font-semibold">
                    <i id="unitEntryIcon" class="fas fa-chart-line"></i>
                    <span id="unitEntryPercent">-</span>
                </div>
            </div>

            <!-- Comparison -->
            <div class="text-sm">
                <span class="text-gray-500">Bulan sebelumnya</span>
                <span id="unitEntryValueBefore" class="font-semibold text-gray-700">-</span>
            </div>
        </div>

    </div>

    <!-- TOTAL AMOUNT -->
    <div class="md:col-span-3 bg-white rounded shadow p-6">
        <h2 class="font-semibold text-gray-600">Total Amount</h2>

        <p class="text-sm text-gray-500 mb-4">Jumlah sebesar Total Amount</p>

        <!-- Skeleton -->
        <div id="totalAmountSkeleton" class="space-y-3">
            <!-- Value -->
            <div
                class="h-8 w-32 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>

            <!-- Trend -->
            <div
                class="h-4 w-20 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>

            <!-- Comparison -->
            <div
                class="h-4 w-40 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200
                    bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]">
            </div>
        </div>

        <!-- CONTENT ASLI -->
        <div id="totalAmountContent" class="hidden space-y-2">
            <div class="flex items-end gap-3">
                <!-- Value -->
                <p id="totalAmountValue" class="text-3xl font-bold">
                    -
                </p>

                <!-- Trend -->
                <div id="totalAmountTrend" class="flex items-center gap-1 text-green-600 text-sm font-semibold">
                    <i id="totalAmountIcon" class="fas fa-chart-line"></i>
                    <span id="totalAmountPercent">-</span>
                </div>
            </div>

            <!-- Comparison -->
            <div class="text-sm">
                <span class="text-gray-500">Bulan sebelumnya</span>
                <span id="totalAmountBefore" class="font-semibold text-gray-700">-</span>
            </div>
        </div>
    </div>

    <!-- TOJ BAR -->
    <div class="md:col-span-6 bg-white rounded shadow p-4">
        <h2 class="font-semibold text-gray-600 mb-2">TOJ 1:1</h2>

        <!-- Skeleton -->
        <div id="tojBarSkeleton" class="h-[260px] flex items-end gap-5 px-2">
            <!-- fake bars -->
            <div
                class="w-10 h-[60%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[40%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[55%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[35%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[50%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[30%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[45%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[25%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[38%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
            <div
                class="w-10 h-[15%] rounded bg-gradient-to-t from-gray-200 via-gray-300 to-gray-200 animate-[shimmer-y_1.3s_infinite] bg-[length:100%_200%]"
            ></div>
        </div>

        <!-- Chart -->
        <div id="tojBar" class="hidden"></div>
    </div>
</div>

<!-- ROW 2 -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <!-- PIE JENIS KELAMIN -->
    <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold text-gray-600 mb-2">Jenis Kelamin</h2>

        <!-- Skeleton -->
        <div
            id="genderPieSkeleton"
            class="relative mx-auto w-[220px] h-[220px] rounded-full bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
        >
            <!-- hole -->
            <div class="absolute inset-6 bg-white rounded-full"></div>
        </div>

        <!-- Chart -->
        <div id="genderPie" class="hidden"></div>
    </div>

    <!-- TYPE MOTOR -->
    <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold text-gray-600 mb-2">Type Motor</h2>

        <!-- Skeleton -->
        <div id="motorBarSkeleton" class="space-y-3 mt-4">
            <!-- row -->
            <div class="flex items-center gap-3">
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-1 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.8] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.6] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-28 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.9] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.5] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>
        </div>

        <!-- Chart -->
        <div id="motorBar" class="hidden"></div>
    </div>

    <!-- PEKERJAAN -->
    <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold text-gray-600 mb-2">
            Jenis Pekerjaan Konsumen
        </h2>

        <!-- Skeleton -->
        <div id="jobSkeleton" class="space-y-3 mt-4">
            <!-- row -->
            <div class="flex items-center gap-3">
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-1 rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.8] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.6] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-28 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.9] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div
                    class="h-4 flex-[0.5] rounded bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-[shimmer-x_1.3s_infinite]"
                ></div>
            </div>
        </div>

        <div id="jobBar" class="hidden"></div>
    </div>
</div>

@include('dashboard.profiling.script')