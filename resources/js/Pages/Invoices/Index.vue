<template>
    <Head title="Faktury - Invoicer" />

    <div>
            <div style="min-height: 100vh; background-color: #101214;">
                <!-- Header -->
                <div style="
                    height: 64px;
                    padding: 0 24px;
                    background-color: #181A1F;
                    border-bottom: 1px solid #2A2E36;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                ">
                    <!-- Logo -->
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="
                            width: 32px;
                            height: 32px;
                            background: linear-gradient(45deg, #18a058, #36ad6a);
                            border-radius: 8px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            font-weight: bold;
                            font-size: 16px;
                            box-shadow: 0 2px 8px rgba(24, 160, 88, 0.3);
                        ">
                            N
                        </div>
                        <div>
                            <div style="font-size: 18px; font-weight: 600; color: #E6E8EB;">
                                Faktury
                            </div>
                            <div style="font-size: 12px; color: #9AA0A6;">
                                Zarządzanie fakturami VAT
                            </div>
                        </div>
                    </div>

                    <!-- Akcje -->
                    <NSpace>
                        <NInput
                            v-model:value="search"
                            placeholder="Wyszukaj faktury..."
                            style="width: 280px;"
                            @keyup.enter="onGlobalFilter"
                            clearable
                        />

                        <NButton
                            @click="loadInvoices"
                            quaternary
                            size="medium"
                            :loading="loading"
                            style="color: #9AA0A6;"
                        >
                            <template #icon>
                                <span style="font-size: 14px;">↻</span>
                            </template>
                            Odśwież
                        </NButton>

                        <NButton @click="openNewInvoice" type="primary">
                            + Dodaj fakturę
                        </NButton>
                    </NSpace>
                </div>

                <!-- Zawartość -->
                <div style="padding: 24px;">
                    <!-- Tabela -->
                    <NCard title="Lista faktur">
                        <template #header-extra>
                            <span style="color: #9AA0A6;">
                                {{ search ? `Znaleziono: ${totalRecords}` : `Łącznie: ${totalRecords}` }} faktur
                            </span>
                        </template>

                        <NDataTable
                            :columns="columns"
                            :data="invoices"
                            :loading="loading"
                            :pagination="pagination"
                            :remote="true"
                            :bordered="false"
                            size="small"
                            style="min-height: 400px;"
                        />
                    </NCard>
                </div>

                <!-- Modal -->
                <NModal
                    v-model:show="showModal"
                    preset="card"
                    :title="editingInvoice ? 'Edytuj fakturę' : 'Dodaj nową fakturę'"
                    style="width: 640px;"
                >
                    <NForm :model="formData" label-placement="left" label-width="140">
                        <NFormItem
                            label="Numer faktury"
                            :validation-status="validationErrors.invoice_number ? 'error' : undefined"
                            :feedback="validationErrors.invoice_number?.[0]"
                        >
                            <NInput
                                v-model:value="formData.invoice_number"
                                placeholder="np. F/2024/001"
                                :status="validationErrors.invoice_number ? 'error' : undefined"
                            />
                        </NFormItem>

                        <NGrid :cols="2" :x-gap="16">
                            <NGridItem>
                                <NFormItem
                                    label="NIP kupującego"
                                    :validation-status="validationErrors.buyer_nip ? 'error' : undefined"
                                    :feedback="validationErrors.buyer_nip?.[0]"
                                >
                                    <NInput
                                        v-model:value="formData.buyer_nip"
                                        placeholder="10 cyfr"
                                        maxlength="10"
                                        :status="validationErrors.buyer_nip ? 'error' : undefined"
                                    />
                                </NFormItem>
                            </NGridItem>
                            <NGridItem>
                                <NFormItem
                                    label="NIP sprzedającego"
                                    :validation-status="validationErrors.seller_nip ? 'error' : undefined"
                                    :feedback="validationErrors.seller_nip?.[0]"
                                >
                                    <NInput
                                        v-model:value="formData.seller_nip"
                                        placeholder="10 cyfr"
                                        maxlength="10"
                                        :status="validationErrors.seller_nip ? 'error' : undefined"
                                    />
                                </NFormItem>
                            </NGridItem>
                        </NGrid>

                        <NFormItem
                            label="Nazwa produktu"
                            :validation-status="validationErrors.product_name ? 'error' : undefined"
                            :feedback="validationErrors.product_name?.[0]"
                        >
                            <NInput
                                v-model:value="formData.product_name"
                                placeholder="np. Usługi programistyczne"
                                :status="validationErrors.product_name ? 'error' : undefined"
                            />
                        </NFormItem>

                        <NFormItem
                            label="Kwota netto"
                            :validation-status="validationErrors.net_amount ? 'error' : undefined"
                            :feedback="validationErrors.net_amount?.[0]"
                        >
                            <NInputNumber
                                v-model:value="formData.net_amount"
                                :min="0"
                                :precision="2"
                                style="width: 100%"
                                placeholder="0.00"
                                :status="validationErrors.net_amount ? 'error' : undefined"
                            />
                        </NFormItem>

                        <NGrid :cols="2" :x-gap="16">
                            <NGridItem>
                                <NFormItem
                                    label="Data wystawienia"
                                    :validation-status="validationErrors.issue_date ? 'error' : undefined"
                                    :feedback="validationErrors.issue_date?.[0]"
                                >
                                    <NDatePicker
                                        v-model:value="formData.issue_date"
                                        type="date"
                                        style="width: 100%"
                                        :status="validationErrors.issue_date ? 'error' : undefined"
                                    />
                                </NFormItem>
                            </NGridItem>
                            <NGridItem>
                                <NFormItem
                                    label="Data sprzedaży"
                                    :validation-status="validationErrors.sale_date ? 'error' : undefined"
                                    :feedback="validationErrors.sale_date?.[0]"
                                >
                                    <NDatePicker
                                        v-model:value="formData.sale_date"
                                        type="date"
                                        style="width: 100%"
                                        :status="validationErrors.sale_date ? 'error' : undefined"
                                    />
                                </NFormItem>
                            </NGridItem>
                        </NGrid>
                    </NForm>

                    <template #action>
                        <NSpace>
                            <NButton @click="showModal = false">Anuluj</NButton>
                            <NButton type="primary" @click="saveInvoice" :loading="saving">
                                {{ editingInvoice ? 'Zaktualizuj' : 'Utwórz' }}
                            </NButton>
                        </NSpace>
                    </template>
                </NModal>
            </div>
    </div>
</template>

<script setup>
import { ref, onMounted, h, computed, nextTick } from 'vue'
import { Head } from '@inertiajs/vue3'
import {
    NButton, NInput, NInputNumber, NDatePicker, NDataTable, NModal, NForm,
    NFormItem, NGrid, NGridItem, NTag, NPopconfirm, NCard, NSpace, NStatistic,
    useNotification
} from 'naive-ui'

// Notification
const notification = useNotification()

// State
const invoices = ref([])
const loading = ref(false)
const saving = ref(false)
const totalRecords = ref(0)
const totalAmount = ref(0)
const monthlyCount = ref(0)
const lastEditDate = ref('')
const showModal = ref(false)

// Pagination state
const currentPage = ref(1)
const pageSize = ref(10)
const lastPage = ref(1)
const editingInvoice = ref(null)
const search = ref('')
const validationErrors = ref({})

// Notification provider

const formData = ref({
    invoice_number: '',
    buyer_nip: '',
    seller_nip: '7582058098',
    product_name: '',
    net_amount: 0,
    issue_date: null,
    sale_date: null
})

const API_BASE = '/api'

// Columns configuration
const columns = computed(() => [
    {
        title: 'Nr faktury',
        key: 'invoice_number',
        width: 120,
        render: (row) => h(NTag, { type: 'primary', size: 'small' }, { default: () => row.invoice_number })
    },
    {
        title: 'NIP kupującego',
        key: 'buyer_nip',
        width: 140,
    },
    {
        title: 'NIP sprzedającego',
        key: 'seller_nip',
        width: 140,
    },
    {
        title: 'Produkt',
        key: 'product_name',
        width: 100,
        render: (row) => h(NTag, { type: 'success', size: 'small' }, { default: () => row.product_name })
    },
    {
        title: 'Kwota netto',
        key: 'net_amount',
        width: 120,
        render: (row) => h('span', { style: 'font-weight: 600; color: #18A058;' }, formatCurrency(row.net_amount))
    },
    {
        title: 'Data wystawienia',
        key: 'issue_date',
        width: 120,
        render: (row) => formatDate(row.issue_date)
    },
    {
        title: 'Data sprzedaży',
        key: 'sale_date',
        width: 120,
        render: (row) => formatDate(row.sale_date)
    },
    {
        title: 'Akcje',
        key: 'actions',
        width: 120,
        render: (row) => h('div', { style: 'display: flex; gap: 6px; justify-content: center;' }, [
            h(NButton, {
                size: 'tiny',
                quaternary: true,
                onClick: () => openEditInvoice(row),
                style: 'color: #9AA0A6; padding: 4px 8px;'
            }, { default: () => 'Edytuj' }),
            h(NPopconfirm, {
                onPositiveClick: () => deleteInvoice(row),
                positiveText: 'Usuń',
                negativeText: 'Anuluj'
            }, {
                trigger: () => h(NButton, {
                    size: 'tiny',
                    quaternary: true,
                    style: 'color: #9AA0A6; padding: 4px 8px;'
                }, { default: () => 'Usuń' }),
                default: () => `Czy na pewno usunąć fakturę ${row.invoice_number}?`
            })
        ])
    }
])

// Pagination
const pagination = computed(() => ({
    page: currentPage.value,
    pageSize: pageSize.value,
    itemCount: totalRecords.value,
    pageCount: lastPage.value,
    showSizePicker: true,
    pageSizes: [5, 10, 20, 50],
    'onUpdate:page': (page) => {
        currentPage.value = page
        loadInvoices()
    },
    'onUpdate:pageSize': (size) => {
        pageSize.value = size
        currentPage.value = 1
        loadInvoices()
    }
}))

// API functions
const loadInvoices = async () => {
    loading.value = true
    try {
        const response = await fetch(`${API_BASE}/invoices?page=${currentPage.value}&per_page=${pageSize.value}&q=${encodeURIComponent(search.value)}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        const data = await response.json()

        invoices.value = data.data || []
        totalRecords.value = data.total || 0

        // Aktualizuj dane paginacji z odpowiedzi API
        if (data.current_page) {
            currentPage.value = data.current_page
        }
        if (data.per_page) {
            pageSize.value = data.per_page
        }
        if (data.last_page) {
            lastPage.value = data.last_page
        }

        calculateStats()

    } catch (e) {
        console.error('API Error:', e)

        // Pokaż notyfikację błędu ładowania
        notification.error({
            title: 'Błąd ładowania',
            content: 'Nie udało się załadować listy faktur. Sprawdź połączenie z internetem.',
            duration: 5000
        })
    } finally {
        loading.value = false
    }
}

const calculateStats = () => {
    totalAmount.value = invoices.value.reduce((sum, inv) => sum + parseFloat(inv.net_amount || 0), 0)

    const currentMonth = new Date().getMonth()
    const currentYear = new Date().getFullYear()
    monthlyCount.value = invoices.value.filter(inv => {
        const date = new Date(inv.issue_date)
        return date.getMonth() === currentMonth && date.getFullYear() === currentYear
    }).length

    const lastSale = invoices.value.reduce((latest, inv) => {
        const saleDate = new Date(inv.sale_date)
        return saleDate > latest ? saleDate : latest
    }, new Date(0))
    lastEditDate.value = formatDate(lastSale.toISOString().split('T')[0])
}

const openNewInvoice = () => {
    editingInvoice.value = null
    validationErrors.value = {} // Wyczyść błędy walidacji
    formData.value = {
        invoice_number: '',
        buyer_nip: '',
        seller_nip: '7582058098',
        product_name: '',
        net_amount: 0,
        issue_date: Date.now(),
        sale_date: Date.now()
    }
    showModal.value = true
}

const openEditInvoice = (invoice) => {
    editingInvoice.value = invoice
    validationErrors.value = {} // Wyczyść błędy walidacji
    formData.value = {
        invoice_number: invoice.invoice_number,
        buyer_nip: invoice.buyer_nip,
        seller_nip: invoice.seller_nip,
        product_name: invoice.product_name,
        net_amount: parseFloat(invoice.net_amount),
        issue_date: new Date(invoice.issue_date).getTime(),
        sale_date: new Date(invoice.sale_date).getTime()
    }
    showModal.value = true
}

const saveInvoice = async () => {
    saving.value = true
    validationErrors.value = {} // Wyczyść poprzednie błędy

    try {
        const payload = {
            ...formData.value,
            issue_date: new Date(formData.value.issue_date).toISOString().split('T')[0],
            sale_date: new Date(formData.value.sale_date).toISOString().split('T')[0]
        }

        const url = editingInvoice.value ? `${API_BASE}/invoices/${editingInvoice.value.id}` : `${API_BASE}/invoices`
        const method = editingInvoice.value ? 'PUT' : 'POST'

        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify(payload)
        })

        const result = await res.json()

        if (res.ok) {
            showModal.value = false
            await loadInvoices()

            // Pokaż notyfikację sukcesu
            notification.success({
                title: editingInvoice.value ? 'Faktura zaktualizowana!' : 'Faktura dodana!',
                content: editingInvoice.value
                    ? `Faktura ${formData.value.invoice_number} została pomyślnie zaktualizowana.`
                    : `Faktura ${formData.value.invoice_number} została pomyślnie utworzona.`,
                duration: 4000,
                keepAliveOnHover: true
            })
        } else if (res.status === 422) {
            // Błędy walidacji - wyświetl w formularzu
            validationErrors.value = result.errors || {}
        } else {
            throw new Error(result.message || 'Błąd serwera')
        }

    } catch (error) {
        console.error('Save error:', error)

        // Pokaż notyfikację błędu ogólnego
        notification.error({
            title: 'Błąd zapisu',
            content: 'Wystąpił nieoczekiwany błąd podczas zapisywania faktury. Spróbuj ponownie.',
            duration: 5000
        })
    } finally {
        saving.value = false
    }
}

const deleteInvoice = async (invoice) => {
    try {
        const res = await fetch(`${API_BASE}/invoices/${invoice.id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            }
        })

        if (res.ok) {
            await loadInvoices()

            // Pokaż notyfikację sukcesu usunięcia
            notification.success({
                title: 'Faktura usunięta!',
                content: `Faktura ${invoice.invoice_number} została pomyślnie usunięta z systemu.`,
                duration: 4000,
                keepAliveOnHover: true
            })
        }
    } catch (error) {
        console.error('Delete error:', error)

        // Pokaż notyfikację błędu
        notification.error({
            title: 'Błąd usuwania',
            content: 'Nie udało się usunąć faktury. Spróbuj ponownie.',
            duration: 5000
        })
    }
}

// Utility functions
const formatCurrency = (value) => {
    const num = parseFloat(value || 0)
    return new Intl.NumberFormat('pl-PL', {
        style: 'currency',
        currency: 'PLN'
    }).format(num)
}

const formatDate = (value) => {
    if (!value) return '—'
    try {
        return new Date(value).toLocaleDateString('pl-PL')
    } catch {
        return '—'
    }
}

const onGlobalFilter = () => {
    currentPage.value = 1  // Reset na pierwszą stronę przy wyszukiwaniu
    loadInvoices()
}

// Load data on mount
onMounted(() => {
    loadInvoices()
})
</script>

<style scoped>
/* Dark theme styles */
:deep(.n-card) {
    background-color: #181A1F !important;
    border: 1px solid #2A2E36 !important;
}

:deep(.n-data-table-th) {
    background-color: #1C1E24 !important;
    border-bottom: 1px solid #2A2E36 !important;
}

:deep(.n-data-table-td) {
    border-bottom: 1px solid #30343C !important;
}

:deep(.n-data-table-tr:hover .n-data-table-td) {
    background-color: #1C1E24 !important;
}
</style>
