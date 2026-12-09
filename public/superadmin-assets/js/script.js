document.addEventListener('DOMContentLoaded', function () {

  /* SIDEBAR TOGGLE */

  const sidebarToggle = document.getElementById('sidebarToggle')
  const navbarSearch = document.getElementById('navbarSearch')
  const dashboardDateLabel = document.getElementById('dashboardDateLabel')

  document.querySelectorAll('.dashboard-date-option').forEach(function (option) {
    option.addEventListener('click', function () {
      if (dashboardDateLabel) {
        dashboardDateLabel.textContent = this.textContent.trim()
      }
    })
  })

  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && navbarSearch) {
      e.preventDefault()
      navbarSearch.focus()
    }
  })

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function () {
      if (window.innerWidth <= 991) {
        document.body.classList.toggle('mobile-sidebar-open')
      } else {
        document.body.classList.toggle('sidebar-collapsed')
      }
    })
  }

  /* OPEN ALL SIDEBAR MENU GROUPS ON EVERY PAGE */

  document.querySelectorAll('.admin-sidebar .collapse[id]').forEach(function (menu) {
    const toggle = document.querySelector('.admin-sidebar [data-bs-target="#' + menu.id + '"]')

    menu.classList.add('show')

    if (toggle) {
      toggle.classList.remove('collapsed')
      toggle.setAttribute('aria-expanded', 'true')
    }
  })

  /* CLOSE MOBILE SIDEBAR */

  document.addEventListener('click', function (e) {
    if (
      window.innerWidth <= 991 &&
      document.body.classList.contains('mobile-sidebar-open') &&
      !e.target.closest('.admin-sidebar') &&
      !e.target.closest('#sidebarToggle')
    ) {
      document.body.classList.remove('mobile-sidebar-open')
    }
  })

  const sidebarMenu = document.querySelector('.sidebar-menu')

  if (sidebarMenu) {
    sidebarMenu.addEventListener('click', function (e) {
      const link = e.target.closest('a')

      if (!link || !sidebarMenu.contains(link)) {
        return
      }

      sidebarMenu.querySelectorAll('a.active').forEach(function (activeLink) {
        activeLink.classList.remove('active')
      })
      link.classList.add('active')

      if (link.getAttribute('href') === '#') {
        e.preventDefault()
      }
    })
  }

  /* REVENUE LINE CHART */

  const revenueCtx = document.getElementById('revenueChart')
  const revenuePeriodLabel = document.getElementById('revenuePeriodLabel')

  if (revenueCtx && typeof Chart !== 'undefined') {
    const revenueGradient = revenueCtx.getContext('2d')
      .createLinearGradient(0, 0, 0, 160)

    revenueGradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)')
    revenueGradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)')

    const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
    const monthlyRevenue = [15, 22, 25, 32, 37, 45, 41, 48, 44, 52, 55, 60]
    const now = new Date()
    const currentMonth = now.getMonth()
    const currentYear = now.getFullYear()
    const getRevenuePeriod = function (period) {
      let startDate = new Date(currentYear, 0, 1)

      if (period === 'Last 6 months') {
        startDate = new Date(currentYear, currentMonth - 5, 1)
      } else if (period === 'Last 12 months') {
        startDate = new Date(currentYear, currentMonth - 11, 1)
      }

      const labels = []
      const values = []

      for (let date = startDate; date <= new Date(currentYear, currentMonth, 1); date.setMonth(date.getMonth() + 1)) {
        labels.push(monthLabels[date.getMonth()])
        values.push(monthlyRevenue[date.getMonth()])
      }

      return { labels: labels, values: values }
    }
    const initialRevenuePeriod = getRevenuePeriod('Last 6 months')
    const revenueChart = new Chart(revenueCtx, {
      type: 'line',

      data: {
        labels: initialRevenuePeriod.labels,

        datasets: [{
          label: 'Revenue',
          data: initialRevenuePeriod.values,
          borderColor: '#1760dc',
          backgroundColor: revenueGradient,
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointRadius: 2,
          pointHoverRadius: 5,
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#1760dc',
          pointBorderWidth: 2
        }]
      },

      options: {
        responsive: true,
        maintainAspectRatio: false,

        interaction: {
          intersect: false,
          mode: 'index'
        },

        plugins: {
          legend: {
            display: false
          },

          tooltip: {
            backgroundColor: '#142b50',
            padding: 10,
            displayColors: false,

            callbacks: {
              label: function (context) {
                return '₹' + context.parsed.y + 'L'
              }
            }
          }
        },

        scales: {
          x: {
            grid: {
              display: false
            },
            border: {
              display: false
            },
            ticks: {
              font: { family: 'Poppins', size: 10, weight: '500' },
              color: '#667085',
              padding: 6
            }
          },

          y: {
            min: 0,
            max: 60,

            ticks: {
              stepSize: 15,
              font: { family: 'Poppins', size: 10, weight: '500' },
              color: '#667085',
              padding: 6,

              callback: function (value) {
                return '₹' + value + 'L'
              }
            },

            border: {
              display: false,
              dash: [3, 3]
            },

            grid: {
              color: '#edf0f5'
            }
          }
        }
      }
    })

    document.querySelectorAll('.graph-filter-option').forEach(function (option) {
      option.addEventListener('click', function () {
        const selectedPeriod = this.dataset.period
        if (revenuePeriodLabel && selectedPeriod) {
          revenuePeriodLabel.textContent = selectedPeriod
        }

        const periodData = getRevenuePeriod(selectedPeriod)
        revenueChart.data.labels = periodData.labels
        revenueChart.data.datasets[0].data = periodData.values
        revenueChart.update()
      })
    })
  }

  /* SUBSCRIPTION DOUGHNUT CHART */

  const subscriptionCtx = document.getElementById('subscriptionChart')

  if (subscriptionCtx && typeof Chart !== 'undefined') {
    new Chart(subscriptionCtx, {
      type: 'doughnut',

      data: {
        labels: ['Premium', 'Standard', 'Basic', 'Enterprise'],

        datasets: [{
          data: [35, 29, 21, 15],

          backgroundColor: [
            '#073d9b',
            '#2465d5',
            '#6496ef',
            '#a6c5fa'
          ],

          borderWidth: 0,
          hoverOffset: 5
        }]
      },

      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',

        plugins: {
          legend: {
            display: false
          },

          tooltip: {
            backgroundColor: '#142b50',
            padding: 10,

            callbacks: {
              label: function (context) {
                return context.label + ': ' + context.parsed + '%'
              }
            }
          }
        }
      }
    })
  }

  /* REGISTRATION BAR CHART */

  const registrationCtx = document.getElementById('registrationChart')

  if (registrationCtx && typeof Chart !== 'undefined') {
    const regLabels = (window.superadminChartData && window.superadminChartData.registrationLabels) || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
    const regValues = (window.superadminChartData && window.superadminChartData.registrationValues) || [32, 45, 37, 58, 53, 70, 61]

    new Chart(registrationCtx, {
      type: 'bar',

      data: {
        labels: regLabels,

        datasets: [{
          label: 'New businesses',
          data: regValues,
          backgroundColor: '#1d5dd2',
          borderRadius: 3,
          borderSkipped: false,
          barPercentage: 0.85,
          categoryPercentage: 0.85
        }]
      },

      options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
          legend: {
            display: false
          },

          tooltip: {
            backgroundColor: '#142b50',
            padding: 10,
            displayColors: false
          }
        },

        scales: {
          x: {
            grid: {
              display: false
            },

            border: {
              display: false
            },

            ticks: {
              font: { family: 'Poppins', size: 10, weight: '500' },
              color: '#667085',
              padding: 6
            }
          },

          y: {
            display: false,
            beginAtZero: true,

            grid: {
              display: false
            }
          }
        }
      }
    })
  }
})

// ===================== PLANS & PRICING PAGE =====================
/**
 * Plans & Pricing Page JavaScript
 * 
 * This section handles all the interactive functionality for the Plans & Pricing page (plan-price.php)
 * 
 * Functionality:
 * - Billing period toggle (monthly, quarterly, half-yearly, yearly)
 * - Create new plan modal
 * - Edit existing plan modal
 * 
 * Events handled:
 * - Billing option click → Updates prices
 * - Create plan button → Opens create modal
 * - Edit plan button → Opens edit modal with plan data
 */

document.addEventListener('DOMContentLoaded', function () {

  /* BILLING PERIOD TOGGLE */

  const billingOptions = document.querySelectorAll('.billing-option')

  const priceMultipliers = {
    monthly: 1,
    quarterly: 0.95,
    halfyearly: 0.90,
    yearly: 0.80
  }

  const periodLabels = {
    monthly: '',
    quarterly: 'Billed quarterly · Monthly equivalent',
    halfyearly: 'Billed half-yearly · Monthly equivalent',
    yearly: 'Billed yearly · Monthly equivalent'
  }

  function updatePrices (period) {
    document.querySelectorAll('.pricing-card').forEach(function (card) {
      const priceElement = card.querySelector('.price-value')

      if (!priceElement) return

      if (priceElement.dataset.custom === 'true') {
        const customBillingNote = card.querySelector('.billing-note')
        if (customBillingNote) customBillingNote.textContent = ''
        return
      }

      const basePrice = Number(priceElement.dataset.monthly || 0)

      const finalPrice = Math.round(
        basePrice * priceMultipliers[period]
      )

      priceElement.textContent =
        '₹' + finalPrice.toLocaleString('en-IN')

      const note = card.querySelector('.billing-note')

      if (note) {
        note.textContent = periodLabels[period]
      }
    })
  }

  billingOptions.forEach(function (button) {
    button.addEventListener('click', function () {
      billingOptions.forEach(function (option) {
        option.classList.remove('active')
      })

      this.classList.add('active')
    })
  })

  // ===================== BOOTSTRAP MODAL =====================

  const planModalElement = document.getElementById('planModal')
  const planForm = document.getElementById('planForm')

  if (!planModalElement || !planForm) {
    return
  }

  if (typeof bootstrap === 'undefined') {
    console.error('Bootstrap JavaScript is not loaded.')
    return
  }

  const planModal = bootstrap.Modal.getOrCreateInstance(planModalElement)

  let editingCard = null
  let modalMode = 'create'

  // ===================== MODAL FIELD MODE =====================

  function setFieldMode (mode) {
    modalMode = mode

    const createFields = document.querySelectorAll('.create-only-field')
    const editFields = document.querySelectorAll('.edit-only-field')

    createFields.forEach(function (field) {
      field.hidden = mode !== 'create'

      const input = field.querySelector('input')

      if (input) {
        input.disabled = mode !== 'create'
        input.required = mode === 'create'
      }
    })

    editFields.forEach(function (field) {
      field.hidden = mode !== 'edit'

      const input = field.querySelector('input')

      if (input) {
        input.disabled = mode !== 'edit'
        input.required = mode === 'edit'
      }
    })

    const modalTitle = document.getElementById('planModalTitle')
    const priceLabel = document.querySelector('label[for="planPrice"]')
    const priceInput = document.getElementById('planPrice')

    if (mode === 'create') {
      modalTitle.textContent = 'Create Plan'

      if (priceLabel) {
        priceLabel.innerHTML = 'Monthly price <span class="required">*</span>'
      }

      if (priceInput) {
        priceInput.placeholder = 'Enter monthly price'
      }
    } else {
      const selectedName =
      editingCard.querySelector('.plan-name').textContent.trim()

      modalTitle.textContent = 'Edit ' + selectedName + ' Plan'

      if (priceLabel) {
        priceLabel.innerHTML = 'Price <span class="required">*</span>'
      }

      if (priceInput) {
        priceInput.placeholder = 'Enter price'
      }
    }
  }

  // ===================== CREATE PLAN =====================

  window.openCreateModal = function () {
    editingCard = null

    planForm.reset()

    setFieldMode('create')

    planModal.show()
  }

  // ===================== EDIT PLAN =====================

  window.editPlan = function (button) {
    editingCard = button.closest('.pricing-card')

    if (!editingCard) return

    const name =
    editingCard.querySelector('.plan-name').textContent.trim()

    const monthlyPrice =
    editingCard.querySelector('.price-value').dataset.monthly

    planForm.reset()

    document.getElementById('planName').value = name

    document.getElementById('planPrice').value = monthlyPrice || ''

    document.getElementById('planStorage').value = ''

    document.getElementById('planTrial').value = ''

    setFieldMode('edit')

    planModal.show()
  }

  console.log('JewelERP Pricing JavaScript loaded successfully.')
})

// ===========support-ticket========== //

/* ===============================
 SEARCH TICKETS
================================ */

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ticketSearch')
  const statusFilter = document.getElementById('ticketStatusFilter')
  const tableRows = document.querySelectorAll('#ticketTableBody tr')

  if (!searchInput || !statusFilter) return

  function filterTickets () {
    const searchValue = searchInput.value.toLowerCase()
    const selectedStatus = statusFilter.value.toLowerCase()

    tableRows.forEach(function (row) {
      const rowText = row.textContent.toLowerCase()

      const statusText =
      row.querySelector('.ticket-status').textContent
        .trim().toLowerCase()

      const matchesSearch = rowText.includes(searchValue)

      const matchesStatus =
      selectedStatus === 'all' ||
      statusText.includes(selectedStatus)

      row.style.display =
        matchesSearch && matchesStatus ? '' : 'none'
    })
  }

  searchInput.addEventListener('input', filterTickets)

  statusFilter.addEventListener('change', filterTickets)

  /* CREATE TICKET FRONTEND */

  const createTicketForm =
  document.getElementById('createTicketForm')

  if (createTicketForm) {
    createTicketForm.addEventListener('submit', function (e) {
      e.preventDefault()

      alert('Ticket submitted successfully! Connect this form to Laravel backend to save tickets.')

      const modalElement =
      document.getElementById('createTicketModal')

      const modal =
      bootstrap.Modal.getOrCreateInstance(modalElement)

      modal.hide()

      createTicketForm.reset()
    })
  }

  /* DOWNLOAD CSV */

  const downloadButton =
  document.getElementById('downloadTicketBtn')

  if (downloadButton) {
    downloadButton.addEventListener('click', function () {
      const table = document.querySelector('.ticket-table')

      const rows = Array.from(table.querySelectorAll('tr'))

      const csv = rows.map(function (row) {
        return Array.from(row.querySelectorAll('th, td'))
          .map(function (cell) {
            return '"' + cell.innerText.replace(/"/g, '""') + '"'
          })
          .join(',')
      }).join('\n')

      const blob = new Blob([csv], {
        type: 'text/csv;charset=utf-8;'
      })

      const link = document.createElement('a')

      link.href = URL.createObjectURL(blob)

      link.download = 'support-tickets.csv'

      link.click()

      URL.revokeObjectURL(link.href)
    })
  }
})

// ===================== report analysis ===================== //

document.addEventListener('DOMContentLoaded', function () {

  /* ============================
     REVENUE LINE CHART
  ============================ */

  const revenueCanvas = document.getElementById('reportsRevenueChart')

  if (revenueCanvas && typeof Chart !== 'undefined') {
    const ctx = revenueCanvas.getContext('2d')

    const gradient = ctx.createLinearGradient(0, 0, 0, 220)

    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.20)')
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)')

    new Chart(revenueCanvas, {
      type: 'line',

      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],

        datasets: [{
          data: [15, 22, 25, 34, 40, 48],

          borderColor: '#1760dc',
          backgroundColor: gradient,

          fill: true,
          tension: 0.4,
          borderWidth: 2,

          pointRadius: 2,
          pointHoverRadius: 5,

          pointBackgroundColor: '#fff',
          pointBorderColor: '#1760dc',
          pointBorderWidth: 2
        }]
      },

      options: {
        responsive: true,
        maintainAspectRatio: false,

        interaction: {
          intersect: false,
          mode: 'index'
        },

        plugins: {
          legend: {
            display: false
          },

          tooltip: {
            backgroundColor: '#142b50',
            displayColors: false,

            callbacks: {
              label: function (context) {
                return '₹' + context.parsed.y + 'L'
              }
            }
          }

        },

        scales: {
          x: {
            grid: {
              display: false
            },

            border: {
              display: false
            },

            ticks: {
              color: '#8b98aa',
              font: {
                size: 8
              }
            }
          },

          y: {
            min: 0,
            max: 60,

            ticks: {
              stepSize: 15,

              color: '#9aa5b5',

              font: {
                size: 7
              },

              callback: function (value) {
                return '₹' + value + 'L'
              }
            },

            grid: {
              color: '#edf1f6'
            },

            border: {
              display: false
            }
          }

        }

      }

    })
  }

  /* ============================
     PLAN DOUGHNUT CHART
  ============================ */

  const planCanvas = document.getElementById('reportsPlanChart')

  if (planCanvas && typeof Chart !== 'undefined') {
    new Chart(planCanvas, {
      type: 'doughnut',

      data: {
        labels: [
          'Premium',
          'Standard',
          'Basic',
          'Enterprise'
        ],

        datasets: [{
          data: [38, 29, 21, 12],

          backgroundColor: [
            '#073d9b',
            '#2465d5',
            '#6496ef',
            '#a6c5fa'
          ],

          borderWidth: 0,
          hoverOffset: 5
        }]

      },

      options: {
        responsive: true,
        maintainAspectRatio: false,

        cutout: '72%',

        plugins: {
          legend: {
            display: false
          },

          tooltip: {
            backgroundColor: '#142b50',

            callbacks: {
              label: function (context) {
                return context.label + ': ' + context.parsed + '%'
              }
            }
          }

        }

      }

    })
  }

  /* ============================
     REPORT TAB ACTIVE STATE
  ============================ */

  document.querySelectorAll('.report-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.report-tab').forEach(function (item) {
        item.classList.remove('active')
      })

      this.classList.add('active')
    })
  })
})

// ===================== report analysis end ===================== //

// ================coupen and offers========

document.addEventListener('DOMContentLoaded', function () {
  const couponSearch = document.getElementById('couponSearch')
  const couponStatusFilter = document.getElementById('couponStatusFilter')
  const couponTableBody = document.getElementById('couponTableBody')
  const couponForm = document.getElementById('couponForm')
  const couponModalElement = document.getElementById('couponModal')

  if (!couponTableBody) return

  /* =====================================
     SEARCH + STATUS FILTER
  ===================================== */

  function filterCoupons () {
    const searchValue = couponSearch
      ? couponSearch.value.toLowerCase().trim()
      : ''

    const selectedStatus = couponStatusFilter
      ? couponStatusFilter.value
      : 'all'

    const rows = couponTableBody.querySelectorAll('tr')

    let visibleCount = 0

    rows.forEach(function (row) {
      const rowText = row.textContent.toLowerCase()
      const rowStatus = row.dataset.status

      const matchesSearch = rowText.includes(searchValue)

      const matchesStatus =
      selectedStatus === 'all' ||
        rowStatus === selectedStatus

      if (matchesSearch && matchesStatus) {
        row.style.display = ''
        visibleCount++
      } else {
        row.style.display = 'none'
      }
    })

    const recordCount = document.getElementById('couponRecordCount')

    if (recordCount) {
      recordCount.textContent =
        'Showing ' + visibleCount + ' of ' + rows.length
    }
  }

  if (couponSearch) {
    couponSearch.addEventListener('input', filterCoupons)
  }

  if (couponStatusFilter) {
    couponStatusFilter.addEventListener('change', filterCoupons)
  }

  /* =====================================
     CREATE COUPON
  ===================================== */

  if (couponForm) {
    couponForm.addEventListener('submit', function (event) {
      event.preventDefault()

      if (!couponForm.reportValidity()) {
        return
      }

      const code = document.getElementById('couponCode')
        .value.trim().toUpperCase()

      const name = document.getElementById('couponName')
        .value.trim()

      const discountValue = Number(
        document.getElementById('couponDiscount').value
      )

      const validUntil = document.getElementById('couponValidity')
        .value

      if (!code || !name || !discountValue || !validUntil) {
        return
      }

      /* Prevent duplicate coupon codes */

      const existingCodes = Array.from(
        couponTableBody.querySelectorAll('.coupon-code')
      ).map(function (item) {
        return item.textContent.trim().toUpperCase()
      })

      if (existingCodes.includes(code)) {
        alert('This coupon code already exists.')
        return
      }

      /* Format date */

      const formattedDate = new Date(validUntil + 'T00:00:00')
        .toLocaleDateString('en-GB', {
          day: '2-digit',
          month: 'short',
          year: 'numeric'
        })

      /* Discount type */

      const discountType = discountValue <= 100
        ? 'Percentage'
        : 'Fixed'

      const discountText = discountType === 'Percentage'
        ? discountValue + '%'
        : '₹' + discountValue.toLocaleString('en-IN')

      /* Create row */

      const row = document.createElement('tr')

      row.dataset.status = 'active'

      row.innerHTML = `
                <td>
                    <strong class="coupon-code"></strong>
                </td>

                <td>
                    <div class="coupon-name"></div>
                </td>

                <td>${discountType}</td>

                <td>${discountText}</td>

                <td>— ${formattedDate}</td>

                <td>0 / 0</td>

                <td>1</td>

                <td>All plans</td>

                <td>—</td>

                <td>
                    <span class="coupon-status active">
                        ● Active
                    </span>
                </td>

                <td>
                    <button class="coupon-more-btn" type="button">
                        <i class="bi bi-three-dots"></i>
                    </button>
                </td>
            `

      row.querySelector('.coupon-code').textContent = code
      row.querySelector('.coupon-name').textContent = name

      couponTableBody.prepend(row)

      /* Reset form */

      couponForm.reset()

      /* Close modal */

      const modalInstance = bootstrap.Modal.getInstance(
        couponModalElement
      )

      if (modalInstance) {
        modalInstance.hide()
      }

      filterCoupons()
    })
  }

  /* =====================================
     CSV EXPORT
  ===================================== */

  function exportCouponsCSV () {
    const table = document.getElementById('couponTable')

    if (!table) return

    const rows = Array.from(table.querySelectorAll('tr'))
      .filter(function (row) {
        return row.style.display !== 'none'
      })

    const csvContent = rows.map(function (row) {
      return Array.from(row.querySelectorAll('th, td'))
        .map(function (cell) {
          let text = cell.innerText
            .replace(/\s+/g, ' ')
            .trim()

          text = text.replace(/"/g, '""')

          return '"' + text + '"'
        })
        .join(',')
    }).join('\n')

    const blob = new Blob(
      [csvContent],
      {
        type: 'text/csv;charset=utf-8;'
      }
    )

    const downloadUrl = URL.createObjectURL(blob)

    const downloadLink = document.createElement('a')

    downloadLink.href = downloadUrl
    downloadLink.download = 'coupons-offers.csv'

    document.body.appendChild(downloadLink)
    downloadLink.click()
    downloadLink.remove()

    URL.revokeObjectURL(downloadUrl)
  }

  const downloadBtn = document.getElementById('couponDownloadBtn')

  if (downloadBtn) {
    downloadBtn.addEventListener('click', exportCouponsCSV)
  }

  /* =====================================
     MODAL RESET
  ===================================== */

  if (couponModalElement) {
    couponModalElement.addEventListener(
      'hidden.bs.modal',
      function () {
        if (couponForm) {
          couponForm.reset()
        }
      }
    )
  }
})

// ====================lead=enquiries=============
document.addEventListener('DOMContentLoaded', function () {

  /* ==========================================
     SEARCH LEADS
  ========================================== */

  const searchInput = document.getElementById('leadSearch')
  const statusFilter = document.getElementById('leadStatusFilter')
  const tableBody = document.getElementById('leadsTableBody')
  const recordCount = document.getElementById('leadRecordCount')

  function filterLeads () {
    if (!tableBody) return

    const searchValue = searchInput
      ? searchInput.value.toLowerCase().trim()
      : ''

    const selectedStatus = statusFilter
      ? statusFilter.value
      : 'all'

    const rows = tableBody.querySelectorAll('tr')

    let visibleCount = 0

    rows.forEach(function (row) {
      const rowText = row.textContent.toLowerCase()
      const rowStatus = row.dataset.status || ''

      const matchesSearch = rowText.includes(searchValue)

      const matchesStatus =
      selectedStatus === 'all' ||
        rowStatus === selectedStatus

      const showRow = matchesSearch && matchesStatus

      row.style.display = showRow ? '' : 'none'

      if (showRow) {
        visibleCount++
      }
    })

    if (recordCount) {
      recordCount.textContent =
        'Showing 1–' + visibleCount + ' of ' + visibleCount
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', filterLeads)
  }

  if (statusFilter) {
    statusFilter.addEventListener('change', filterLeads)
  }

  /* ==========================================
     ADD LEAD - FRONTEND
  ========================================== */

  const leadForm = document.getElementById('leadForm')
  const leadModalElement = document.getElementById('leadModal')

  if (leadForm && tableBody) {
    leadForm.addEventListener('submit', function (event) {
      event.preventDefault()

      if (!leadForm.reportValidity()) {
        return
      }

      const formData = new FormData(leadForm)

      const contact = formData.get('contact')
      const business = formData.get('business')
      const source = formData.get('source')
      const plan = formData.get('plan')
      const executive = formData.get('executive') || 'Unassigned'
      const followup = formData.get('followup') || '—'

      const leadNumber = tableBody.querySelectorAll('tr').length + 4009

      const newRow = document.createElement('tr')

      newRow.dataset.status = 'New'

      newRow.innerHTML = `
                <td>
                    <a href="#" class="lead-id">
                        LD-${leadNumber}
                    </a>
                </td>

                <td>
                    <div class="lead-contact">
                        <strong></strong>
                        <small></small>
                    </div>
                </td>

                <td></td>
                <td></td>
                <td>${new Date().toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                })}</td>
                <td></td>
                <td></td>

                <td>
                    <span class="lead-status new">
                        <span></span> New
                    </span>
                </td>

                <td>
                    <button class="lead-more-btn" type="button">
                        <i class="bi bi-three-dots"></i>
                    </button>
                </td>
            `

      const contactElements =
      newRow.querySelector('.lead-contact')

      contactElements.querySelector('strong').textContent = contact
      contactElements.querySelector('small').textContent = business

      const cells = newRow.querySelectorAll('td')

      cells[2].textContent = source
      cells[3].textContent = plan
      cells[5].textContent = executive
      cells[6].textContent = followup

      tableBody.prepend(newRow)

      filterLeads()

      leadForm.reset()

      const modal = bootstrap.Modal.getInstance(leadModalElement)

      if (modal) {
        modal.hide()
      }
    })
  }

  /* ==========================================
     INITIAL FILTER
  ========================================== */

  filterLeads()
})

// ===========customer-management=========== //

document.addEventListener('DOMContentLoaded', function () {
  const customerSearch = document.getElementById('customerSearch')
  const addCustomerButton = document.getElementById('addCustomerBtn')
  // if (!customerSearch || !document.getElementById('profileDrawer')) return
if (
    !customerSearch ||
    !document.getElementById('profileDrawer') ||
    document.getElementById('orderOverviewId')
) {
    return;
}
  /* ================= SEARCH ================= */

  customerSearch.addEventListener('input', function () {
    const searchValue = this.value.toLowerCase()

    document.querySelectorAll('#customerTableBody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(searchValue)
        ? ''
        : 'none'
    })
  })

  /* ================= PROFILE DRAWER ================= */

  const profileDrawer = document.getElementById('profileDrawer')
  const profileOverlay = document.getElementById('profileOverlay')
  const customerModalElement = document.getElementById('customerModal')
  const customerModal = customerModalElement
    ? bootstrap.Modal.getOrCreateInstance(customerModalElement)
    : null
  const customerForm = document.getElementById('customerForm')
  const customerModalTitle = document.getElementById('customerModalTitle')
  const saveProfileBtn = document.getElementById('saveProfileBtn')
  const editProfileLabel = document.getElementById('editProfileLabel')
  const editProfileIcon = document.getElementById('editProfileIcon')
  let activeCustomerButton = null
  let editingCustomerButton = null

  function openCustomerModal (customer) {
    if (!customerModal || !customerForm || !customerModalTitle) return

    editingCustomerButton = customer || null
    const isCouponPage = Boolean(document.querySelector('#customerTableBody .coupon-code'))
    customerModalTitle.textContent = isCouponPage
      ? 'Create Coupon'
      : editingCustomerButton
        ? 'Edit Customer'
        : 'Add Customer'
    customerForm.elements.business.value = editingCustomerButton ? editingCustomerButton.dataset.business : ''
    customerForm.elements.owner.value = editingCustomerButton ? editingCustomerButton.dataset.owner : ''
    customerForm.elements.email.value = editingCustomerButton ? editingCustomerButton.dataset.email : ''
    customerForm.elements.phone.value = editingCustomerButton ? editingCustomerButton.dataset.phone : ''
    customerModal.show()
  }

  function closeCustomerModal () {
    if (customerModal) customerModal.hide()
  }

  function customerInitials (business) {
    return business.trim().split(/\s+/).filter(Boolean).map(word => word[0]).join('').substring(0, 2).toUpperCase()
  }

  function setCustomerStatusBadge (badge, status) {
    const statusClass = {
      active: 'status-active',
      trial: 'status-trial',
      expired: 'status-expired',
      expiring: 'status-expiring'
    }[status.toLowerCase()]

    badge.className = 'status-badge' + (statusClass ? ' ' + statusClass : '')
    badge.textContent = '● ' + status
  }

  function setCouponDetailToggle (setting, enabled) {
    const toggle = profileDrawer.querySelector(
      '.coupon-detail-toggle[data-setting="' + setting + '"]'
    )
    if (!toggle) return

    toggle.classList.toggle('is-on', enabled)
    toggle.setAttribute('aria-checked', String(enabled))
    const state = toggle.parentElement.querySelector('.coupon-detail-toggle-state')
    if (state) state.textContent = enabled ? 'On' : 'Off'
  }

  function openCustomerProfile (button) {
    const data = button.dataset
    activeCustomerButton = button

    const row = button.closest('tr')
    const couponCodeField = row && row.querySelector('.coupon-code')
    if (couponCodeField) {
      const cells = row.cells
      const couponCode = couponCodeField.textContent.trim()
      const couponName = cells[1].textContent.trim()
      const eligibility = cells[7].textContent.trim()
      const statusLabel = row.querySelector('.coupon-enable-label')
      const status = statusLabel ? statusLabel.textContent.trim() : 'Enabled'
      const enabled = status.toLowerCase() === 'enabled'

      document.getElementById('profileBusiness').textContent = couponName
      document.getElementById('profileCustomerId').textContent =
        data.couponRef || couponCode
      setCustomerStatusBadge(
        document.getElementById('profileStatus'),
        enabled ? 'Active' : status
      )
      document.getElementById('profileAvatar').textContent =
        couponCode.substring(0, 2).toUpperCase()

      document.getElementById('couponDetailCode').textContent = couponCode
      document.getElementById('couponDetailDiscount').textContent =
        cells[3].textContent.trim()
      document.getElementById('couponDetailEligibility').textContent = eligibility
      document.getElementById('couponDetailPlans').textContent =
        cells[8].textContent.trim()
      setCouponDetailToggle('enabled', enabled)
      setCouponDetailToggle(
        'firstSignupOnly',
        row.dataset.firstSignupOnly
          ? row.dataset.firstSignupOnly === 'true'
          : /first signup/i.test(eligibility)
      )
      setCouponDetailToggle(
        'oneUsePerCustomer',
        row.dataset.oneUsePerCustomer
          ? row.dataset.oneUsePerCustomer === 'true'
          : cells[6].textContent.trim() === '1'
      )

      profileDrawer.classList.remove('edit-mode')
      profileDrawer.querySelectorAll('.profile-tab').forEach(tab => tab.classList.remove('active')
      )
      profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active')
      )
      profileDrawer.querySelector('.profile-tab[data-tab="settings"]').classList.add('active')
      profileDrawer.querySelector('#tab-settings').classList.add('active')
      profileDrawer.classList.add('active')
      profileOverlay.classList.add('active')
      document.body.style.overflow = 'hidden'
      return
    }

    document.getElementById('profileBusiness').textContent = data.business
    document.getElementById('profileCustomerId').textContent = data.id
    setCustomerStatusBadge(document.getElementById('profileStatus'), data.status)
    document.getElementById('profileAvatar').textContent = data.business
      .split(' ')
      .map(word => word[0])
      .join('')
      .substring(0, 2)
      .toUpperCase()

    document.getElementById('fieldOwner').textContent = data.owner
    document.getElementById('fieldCustomerId').textContent = data.id
    document.getElementById('fieldEmail').textContent = data.email
    document.getElementById('fieldPhone').textContent = data.phone
    document.getElementById('fieldStatus').textContent = data.status
    document.getElementById('fieldDate').textContent = data.date
    document.getElementById('fieldLogin').textContent = data.login || '1 hr ago'
    document.getElementById('fieldBusiness').textContent = data.business

    ;[
      ['fieldOrders', data.orders],
      ['fieldPersonalOwner', data.owner],
      ['fieldPersonalEmail', data.email],
      ['fieldPersonalPhone', data.phone]
    ].forEach(function ([fieldId, value]) {
      const field = profileDrawer.querySelector('#' + fieldId)
      if (field) field.textContent = value
    })

    // Editable inputs
    document.getElementById('inputOwner').value = data.owner
    document.getElementById('inputCustomerId').value = data.id
    document.getElementById('inputEmail').value = data.email
    document.getElementById('inputPhone').value = data.phone
    document.getElementById('inputStatus').value = data.status
    document.getElementById('inputDate').value = data.date
    document.getElementById('inputLogin').value = data.login || '1 hr ago'
    document.getElementById('inputBusiness').value = data.business
    if (editProfileLabel) editProfileLabel.textContent = 'Edit'
    if (editProfileIcon) {
      editProfileIcon.classList.remove('bi-x-lg')
      editProfileIcon.classList.add('bi-pencil')
    }

    // Reset edit mode and tabs
    profileDrawer.classList.remove('edit-mode')
    profileDrawer.querySelectorAll('.profile-tab').forEach(tab => tab.classList.remove('active'))
    profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))
    const overviewTab = profileDrawer.querySelector('.profile-tab[data-tab="overview"]')
    const overviewContent = profileDrawer.querySelector('#tab-overview')
    if (overviewTab) overviewTab.classList.add('active')
    if (overviewContent) overviewContent.classList.add('active')

    profileDrawer.classList.add('active')
    profileOverlay.classList.add('active')
    document.body.style.overflow = 'hidden'
  }

  function closeCustomerProfile () {
    profileDrawer.classList.remove('active', 'edit-mode')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }

  document.querySelectorAll('.view-customer').forEach(button => {
    button.addEventListener('click', function (event) {
      const row = button.closest('tr')
      if (row && row.querySelector('.coupon-code')) {
        event.stopPropagation()
      }
      openCustomerProfile(button)
    })
  })

  const customerTableBody = document.getElementById('customerTableBody')
  if (customerTableBody) {
    customerTableBody.addEventListener('click', function (event) {
      const row = event.target.closest('tr')
      if (
        !row ||
        !customerTableBody.contains(row) ||
        !row.querySelector('.coupon-code') ||
        event.target.closest('button')
        ) return

      const viewButton = row.querySelector('.view-customer')
      if (viewButton) openCustomerProfile(viewButton)
    })
  }

  document.getElementById('closeProfile').addEventListener('click', closeCustomerProfile)
  profileOverlay.addEventListener('click', closeCustomerProfile)

  /* ================= PROFILE TABS ================= */

  profileDrawer.querySelectorAll('.profile-tab').forEach(tab => {
    tab.addEventListener('click', function () {
      const tabName = this.dataset.tab
      const tabContent = profileDrawer.querySelector('#tab-' + tabName)

      profileDrawer.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'))
      profileDrawer.querySelectorAll('.profile-content').forEach(c => c.classList.remove('active'))

      this.classList.add('active')
      if (tabContent) tabContent.classList.add('active')
    })
  })

  profileDrawer.addEventListener('click', function (event) {
    const customerCouponToggle = event.target.closest('.customer-coupon-toggle')
    if (customerCouponToggle) {
      const enabled = customerCouponToggle.getAttribute('aria-checked') !== 'true'
      customerCouponToggle.setAttribute('aria-checked', String(enabled))
      customerCouponToggle.classList.toggle('is-on', enabled)

      const state = customerCouponToggle
        .closest('.customer-coupon-control')
        .querySelector('.customer-coupon-state')
      if (state) {
        state.textContent = enabled ? 'Enabled' : 'Disabled'
        state.classList.toggle('is-enabled', enabled)
      }

      if (customerCouponToggle.dataset.code === 'WELCOME25') {
        const noticeTitle = profileDrawer.querySelector('#customerCouponNoticeTitle')
        const noticeText = profileDrawer.querySelector('#customerCouponNoticeText')
        if (noticeTitle) {
          noticeTitle.textContent = enabled
            ? 'First signup coupon is enabled'
            : 'First signup coupon is disabled'
        }
        if (noticeText) {
          noticeText.textContent = enabled
            ? "WELCOME25 will be suggested on this customer's first subscription."
            : "WELCOME25 won't be suggested on this customer's first subscription."
        }
      }
      return
    }
    const toggle = event.target.closest('.coupon-detail-toggle')
    if (!toggle) return

    const enabled = toggle.getAttribute('aria-checked') !== 'true'
    setCouponDetailToggle(toggle.dataset.setting, enabled)
  })

  /* ================= EDIT PROFILE ================= */

  const editProfileButton = document.getElementById('editProfileBtn')
  editProfileButton && editProfileButton.addEventListener('click', function () {
    const couponRow = activeCustomerButton && activeCustomerButton.closest('tr')
    if (couponRow && couponRow.querySelector('.coupon-code')) {
      const firstToggle = profileDrawer.querySelector('.coupon-detail-toggle')
      if (firstToggle) firstToggle.focus()
      return
    }
    openCustomerModal(activeCustomerButton)
  })

  saveProfileBtn.addEventListener('click', function () {
    const couponRow = activeCustomerButton && activeCustomerButton.closest('tr')
    if (couponRow && couponRow.querySelector('.coupon-code')) {
      const isEnabled = profileDrawer.querySelector(
          '.coupon-detail-toggle[data-setting="enabled"]'
        ).getAttribute('aria-checked') === 'true'
      const firstSignupOnly = profileDrawer.querySelector(
          '.coupon-detail-toggle[data-setting="firstSignupOnly"]'
        ).getAttribute('aria-checked') === 'true'
      const oneUsePerCustomer = profileDrawer.querySelector(
          '.coupon-detail-toggle[data-setting="oneUsePerCustomer"]'
        ).getAttribute('aria-checked') === 'true'

      couponRow.dataset.firstSignupOnly = String(firstSignupOnly)
      couponRow.dataset.oneUsePerCustomer = String(oneUsePerCustomer)
      if (!couponRow.dataset.originalEligibility) {
        const currentEligibility = couponRow.cells[7].textContent.trim()
        couponRow.dataset.originalEligibility = /first signup/i.test(currentEligibility)
          ? 'Eligible customers'
          : currentEligibility
      }
      couponRow.cells[7].textContent = firstSignupOnly
        ? 'First signup'
        : couponRow.dataset.originalEligibility
      couponRow.cells[6].textContent = oneUsePerCustomer ? '1' : 'Unlimited'

      const tableToggle = couponRow.cells[10].querySelector('.coupon-enable-switch')
      const tableLabel = couponRow.cells[10].querySelector('.coupon-enable-label')
      tableToggle.classList.toggle('is-on', isEnabled)
      tableToggle.setAttribute('aria-checked', String(isEnabled))
      tableToggle.setAttribute(
        'aria-label',
        (isEnabled ? 'Disable ' : 'Enable ') +
        couponRow.querySelector('.coupon-code').textContent.trim()
      )
      tableLabel.textContent = isEnabled ? 'Enabled' : 'Disabled'
      couponRow.dataset.status = isEnabled ? 'enabled' : 'disabled'
      setCustomerStatusBadge(
        document.getElementById('profileStatus'),
        isEnabled ? 'Active' : 'Disabled'
      )
      return
    }

    const requiredInputs = [
      document.getElementById('inputBusiness'),
      document.getElementById('inputOwner'),
      document.getElementById('inputCustomerId'),
      document.getElementById('inputEmail'),
      document.getElementById('inputPhone'),
      document.getElementById('inputStatus'),
      document.getElementById('inputDate'),
      document.getElementById('inputLogin')
    ]

    if (requiredInputs.some(input => !input.reportValidity())) {
      return
    }

    updateCustomerRow(activeCustomerButton, {
      business: document.getElementById('inputBusiness').value.trim(),
      owner: document.getElementById('inputOwner').value.trim(),
      id: document.getElementById('inputCustomerId').value.trim(),
      email: document.getElementById('inputEmail').value.trim(),
      phone: document.getElementById('inputPhone').value.trim(),
      status: document.getElementById('inputStatus').value.trim(),
      date: document.getElementById('inputDate').value.trim(),
      login: document.getElementById('inputLogin').value.trim()
    })

    openCustomerProfile(activeCustomerButton)
  })

  addCustomerButton && addCustomerButton.addEventListener('click', function () {
    openCustomerModal()
  })

  customerModalElement && customerModalElement.addEventListener('shown.bs.modal', function () {
    customerForm.elements.business.focus()
  })
  customerModalElement && customerModalElement.addEventListener('hidden.bs.modal', function () {
    customerForm.reset()
    editingCustomerButton = null
    if (profileDrawer.classList.contains('active')) {
      document.body.style.overflow = 'hidden'
    }
  })

  function updateCustomerRow (button, data) {
    const row = button.closest('tr')
    const cells = row.querySelectorAll('td')
    const name = row.querySelector('.customer-name')
    const owner = row.querySelector('.customer-owner')

    row.querySelector('.customer-avatar').textContent = customerInitials(data.business)
    name.textContent = data.business
    owner.textContent = data.owner
    cells[1].textContent = data.email
    cells[2].textContent = data.phone
    button.dataset.business = data.business
    button.dataset.name = data.business
    button.dataset.owner = data.owner
    button.dataset.email = data.email
    button.dataset.phone = data.phone
    if (data.id) {
      button.dataset.id = data.id
      cells[3].textContent = data.id
    }
    if (data.date) {
      button.dataset.date = data.date
      cells[4].textContent = data.date
    }
    if (data.login) {
      button.dataset.login = data.login
    }
    if (data.status) {
      button.dataset.status = data.status
      const statusBadge = cells[7].querySelector('.status-badge')

      if (statusBadge) {
        setCustomerStatusBadge(statusBadge, data.status)
      }
    }

    if (activeCustomerButton === button) {
      document.getElementById('profileBusiness').textContent = data.business
      document.getElementById('profileAvatar').textContent = customerInitials(data.business)
      document.getElementById('profileCustomerId').textContent = data.id || button.dataset.id
      setCustomerStatusBadge(document.getElementById('profileStatus'), data.status || button.dataset.status)
      document.getElementById('fieldBusiness').textContent = data.business
      document.getElementById('fieldCustomerId').textContent = data.id || button.dataset.id
      document.getElementById('fieldOwner').textContent = data.owner
      document.getElementById('fieldEmail').textContent = data.email
      document.getElementById('fieldPhone').textContent = data.phone
      document.getElementById('fieldStatus').textContent = data.status || button.dataset.status
      document.getElementById('fieldDate').textContent = data.date || button.dataset.date
      document.getElementById('fieldLogin').textContent = data.login || button.dataset.login || '1 hr ago'
      // document.getElementById('fieldPersonalOwner').textContent = data.owner
      // document.getElementById('fieldPersonalEmail').textContent = data.email
      // document.getElementById('fieldPersonalPhone').textContent = data.phone
      ;[
        ['fieldPersonalOwner', data.owner],
        ['fieldPersonalEmail', data.email],
        ['fieldPersonalPhone', data.phone]
      ].forEach(function ([fieldId, value]) {
        const field = document.getElementById(fieldId)
        if (field) field.textContent = value
      })

      document.getElementById('inputBusiness').value = data.business
      document.getElementById('inputOwner').value = data.owner
      document.getElementById('inputEmail').value = data.email
      document.getElementById('inputPhone').value = data.phone
    }
  }

  function addCustomerRow (data) {
    const rows = document.querySelectorAll('#customerTableBody tr')
    let highestId = 0
    rows.forEach(row => {
      const id = parseInt(row.querySelector('.customer-id').textContent.replace(/\D/g, ''), 10)
      if (id > highestId) highestId = id
    })
    const id = 'JER-' + (highestId + 1)
    const row = document.createElement('tr')
    row.innerHTML = '<td><div class="customer-name-cell"><div class="customer-avatar"></div><div><div class="customer-name"></div><div class="customer-owner"></div></div></div></td>' +
      '<td></td><td></td><td class="customer-id"></td><td></td><td>0</td>' +
      '<td><span class="status-badge status-trial">● Trial</span></td>' +
      '<td><span class="status-badge status-active">● Active</span></td>' +
      '<td><button class="view-customer" type="button"><i class="bi bi-eye"></i></button></td>'
    const cells = row.querySelectorAll('td')
    row.querySelector('.customer-avatar').textContent = customerInitials(data.business)
    row.querySelector('.customer-name').textContent = data.business
    row.querySelector('.customer-owner').textContent = data.owner
    cells[1].textContent = data.email
    cells[2].textContent = data.phone
    cells[3].textContent = id
    cells[4].textContent = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })

    const button = row.querySelector('.view-customer')
    Object.assign(button.dataset, {
      name: data.business,
      business: data.business,
      owner: data.owner,
      email: data.email,
      phone: data.phone,
      id: id,
      date: cells[4].textContent,
      orders: '0',
      status: 'Trial'
    })
    button.addEventListener('click', function () {
      openCustomerProfile(button)
    })
    document.getElementById('customerTableBody').appendChild(row)
  }

  customerForm && customerForm.addEventListener('submit', function (event) {
    event.preventDefault()
    const data = {
      business: customerForm.elements.business.value.trim(),
      owner: customerForm.elements.owner.value.trim(),
      email: customerForm.elements.email.value.trim(),
      phone: customerForm.elements.phone.value.trim()
    }

    const couponTableBody = document.getElementById('customerTableBody')
    if (couponTableBody && couponTableBody.querySelector('.coupon-code')) {
      const code = data.business.toUpperCase()
      const discountValue = Number(data.email)

      if (!Number.isFinite(discountValue) || discountValue <= 0) {
        alert('Enter a valid discount value.')
        return
      }

      const duplicateCode = Array.from(
        couponTableBody.querySelectorAll('.coupon-code')
      ).some(function (coupon) {
        return coupon.textContent.trim().toUpperCase() === code
      })

      if (duplicateCode) {
        alert('This coupon code already exists.')
        return
      }

      const discountType = discountValue <= 100 ? 'Percentage' : 'Fixed'
      const discountText = discountType === 'Percentage'
        ? discountValue + '%'
        : '₹' + discountValue.toLocaleString('en-IN')
      const row = document.createElement('tr')
      row.dataset.status = 'enabled'

      const codeCell = row.insertCell()
      const codeElement = document.createElement('strong')
      codeElement.className = 'coupon-code'
      codeElement.textContent = code
      codeCell.appendChild(codeElement)

      const nameCell = row.insertCell()
      const nameElement = document.createElement('span')
      nameElement.className = 'coupon-name'
      nameElement.textContent = data.owner
      nameCell.appendChild(nameElement)

      ;[
        discountType,
        discountText,
        data.phone,
        '0 / 0',
        '1',
        'Eligible customers',
        'All plans',
        '—'
      ].forEach(function (value) {
        row.insertCell().textContent = value
      })

      const statusCell = row.insertCell()
      statusCell.innerHTML =
        '<div class="coupon-enable-cell">' +
        '<button class="coupon-enable-switch is-on" type="button" role="switch" aria-checked="true">' +
        '<span></span>' +
        '</button>' +
        '<span class="coupon-enable-label">Enabled</span>' +
        '</div>'

      const actionCell = row.insertCell()
      const viewButton = document.createElement('button')
      viewButton.className = 'view-customer'
      viewButton.type = 'button'
      viewButton.innerHTML = '<i class="bi bi-eye"></i>'
      Object.assign(viewButton.dataset, {
        name: data.owner,
        business: data.owner,
        owner: 'Eligible customers',
        email: 'All plans',
        phone: '0 / 0',
        id: code,
        date: data.phone,
        orders: '0',
        status: 'Enabled'
      })
      viewButton.addEventListener('click', function (event) {
        event.stopPropagation()
        openCustomerProfile(viewButton)
      })
      actionCell.appendChild(viewButton)

      couponTableBody.prepend(row)
      const recordCount = couponTableBody.querySelectorAll('tr').length
      const footerText = document.querySelector('.table-footer > div')
      if (footerText) {
        footerText.textContent = 'Showing 1–' + recordCount + ' of ' + recordCount
      }

      closeCustomerModal()
      return
    }

    if (editingCustomerButton) {
      updateCustomerRow(editingCustomerButton, data)
    } else {
      addCustomerRow(data)
    }

    closeCustomerModal()
  })
})

// =============orders.php============== //

document.addEventListener('DOMContentLoaded', function () {
  const customerSearch = document.getElementById('customerSearch')
  const orderTableBody = document.getElementById('customerTableBody')
  const profileDrawer = document.getElementById('profileDrawer')
  const profileOverlay = document.getElementById('profileOverlay')
  const orderEditForm = document.getElementById('orderEditForm')
  const orderEditModalElement = document.getElementById('orderEditModal')

  if (!orderTableBody || !profileDrawer || !profileOverlay) return

  const orderEditModal = orderEditModalElement
    ? bootstrap.Modal.getOrCreateInstance(orderEditModalElement)
    : null
  let activeOrderButton = null

  function renderOrderTimeline (orderDate, paymentStatus, deliveryStatus) {
    const timeline = profileDrawer.querySelector('#orderTimeline')
    if (!timeline) return

    const payment = paymentStatus.toLowerCase()
    const delivery = deliveryStatus.toLowerCase()
    const isCancelled = delivery === 'cancelled'
    const isCompleted = delivery === 'completed'
    const isProcessing = delivery === 'processing' || isCompleted
    const isPaymentConfirmed = payment === 'paid' || payment === 'refunded'
    const events = [
      {
        title: isCancelled ? 'Order cancelled' : 'Order completed',
        complete: isCompleted || isCancelled,
        current: !isCompleted && !isCancelled && !isProcessing
      },
      {
        title: isPaymentConfirmed ? 'Payment confirmed' : 'Payment pending',
        complete: isPaymentConfirmed,
        current: !isPaymentConfirmed && !isCancelled
      },
      {
        title: 'Order processing started',
        complete: isProcessing,
        current: delivery === 'processing'
      },
      {
        title: 'Order placed',
        complete: true,
        current: false
      }
    ]

    timeline.replaceChildren(...events.map(function (event) {
      const item = document.createElement('li')
      item.className = 'order-timeline-item'
      if (event.complete) item.classList.add('is-complete')
      if (event.current) item.classList.add('is-current')

      const title = document.createElement('strong')
      title.className = 'order-timeline-title'
      title.textContent = event.title

      const date = document.createElement('time')
      date.className = 'order-timeline-date'
      date.textContent = orderDate

      item.append(title, date)
      return item
    }))
  }

  if (customerSearch) {
    customerSearch.addEventListener('input', function () {
      const searchValue = this.value.toLowerCase()
      orderTableBody.querySelectorAll('tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(searchValue) ? '' : 'none'
      })
    })
  }

  profileDrawer.querySelectorAll('.profile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      profileDrawer.querySelectorAll('.profile-tab').forEach(item => item.classList.remove('active'))
      profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))

      tab.classList.add('active')
      const content = profileDrawer.querySelector('#tab-' + tab.dataset.tab)
      if (content) content.classList.add('active')
    })
  })

  function closeCustomerProfile () {
    profileDrawer.classList.remove('active')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }


orderTableBody.addEventListener('click', function (event) {
    const viewButton = event.target.closest('.view-customer');
    if (!viewButton || !orderTableBody.contains(viewButton)) return;

    activeOrderButton = viewButton;

    const row = viewButton.closest('tr');
    const cells = row.cells;

    const getCellText = index =>
        cells[index]?.textContent.trim().replace(/^●\s*/, '') || '—';

    const data = viewButton.dataset;

    // Header details
    const setText = (id, value) => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value || '—';
        }
    };

    setText('profileBusiness', data.business);
    setText('profileCustomerId', data.id);
    setText('profileStatus', getCellText(6));

    // Invoice details
    setText('detailInvoiceNumber', data.id);
    setText('detailPlan', getCellText(2));
    setText('detailBillingCycle', getCellText(3));
    setText('detailInvoiceDate', data.date || getCellText(4));
    setText('detailTotalAmount', getCellText(5));
    setText('detailPaymentStatus', getCellText(6));

    // Business / customer details
    setText('detailBusinessName', data.business);
    setText('detailAdminName', data.owner);
    setText('detailEmail', data.email);
    setText('detailPhone', data.phone);

    // Invoice status is not provided separately in the current button data.
    setText('detailInvoiceStatus', '—');

    // Payment details not currently available in the button/table.
    setText('detailPaymentId', '—');
    setText('detailPaymentMethod', '—');
    setText('detailPaymentDate', '—');

    // GST details not currently available.
    setText('detailTaxableAmount', '—');
    setText('detailGstRate', '—');
    setText('detailCgst', '—');
    setText('detailSgst', '—');
    setText('detailIgst', '—');

    // Additional details
    setText('detailPlaceOfSupply', '—');
    setText('detailBillingAddress', '—');
    setText('detailInvoiceNumberPdf', data.id);
    setText('detailPdfPath', '—');

    // Open drawer
    profileDrawer.classList.add('active');
    profileOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
});


  document.getElementById('closeProfile').addEventListener('click', closeCustomerProfile)
  profileOverlay.addEventListener('click', closeCustomerProfile)

  const editProfileButton = document.getElementById('editProfileBtn')
  if (editProfileButton && orderEditForm && orderEditModal) {
    editProfileButton.addEventListener('click', function () {
      if (!activeOrderButton) return

      const cells = activeOrderButton.closest('tr').cells
      orderEditForm.elements.title.value = cells[2].textContent.trim()
      orderEditForm.elements.status.value = cells[6].textContent.trim().replace(/^●\s*/, '')
      orderEditForm.elements.owner.value = cells[1].textContent.trim()
      orderEditForm.elements.note.value = activeOrderButton.dataset.internalNote || ''
      orderEditModal.show()
    })

    orderEditForm.addEventListener('submit', function (event) {
      event.preventDefault()
      if (!orderEditForm.reportValidity() || !activeOrderButton) return

      const cells = activeOrderButton.closest('tr').cells
      const title = orderEditForm.elements.title.value.trim()
      const status = orderEditForm.elements.status.value.trim()
      const owner = orderEditForm.elements.owner.value.trim()
      const note = orderEditForm.elements.note.value.trim()

      cells[1].querySelector('strong').textContent = owner
      cells[2].textContent = title
      cells[6].querySelector('.status-badge').textContent = '● ' + status
      activeOrderButton.dataset.internalNote = note

      document.getElementById('profileBusiness').textContent = owner
      document.getElementById('profileStatus').textContent = status
      const customerField = profileDrawer.querySelector('#fieldPersonalOwner')
      if (customerField) customerField.textContent = owner
      document.getElementById('orderOverviewProduct').textContent = title
      document.getElementById('orderOverviewDelivery').textContent = status
      renderOrderTimeline(
        document.getElementById('orderOverviewDate').textContent,
        document.getElementById('orderOverviewPayment').textContent,
        status
      )
      orderEditModal.hide()
    })
  }
})

// ================scbscription================= //

document.addEventListener('DOMContentLoaded', function () {
  const subscriberSearch = document.getElementById('subscriberSearch')
  const subscriberTableBody = document.getElementById('subscriberTableBody')
  const profileDrawer = document.getElementById('subscriberProfileDrawer')
  const profileOverlay = document.getElementById('subscriberProfileOverlay')
  const subscriberEditForm = document.getElementById('subscriberEditForm')
  const subscriberEditModalElement = document.getElementById('subscriberEditModal')
  const extendSubscriptionButton = document.getElementById('extendSubscriptionBtn')
  const pauseSubscriptionButton = document.getElementById('pauseSubscriptionBtn')
  const cancelSubscriptionButton = document.getElementById('cancelSubscriptionBtn')
  const extendSubscriptionModalElement = document.getElementById('extendSubscriptionModal')
  const pauseSubscriptionModalElement = document.getElementById('pauseSubscriptionModal')
  const cancelSubscriptionModalElement = document.getElementById('cancelSubscriptionModal')
  const extensionDaysInput = document.getElementById('subscriberExtensionDays')
  const currentExpiryLabel = document.getElementById('subscriberCurrentExpiry')
  const newExpiryLabel = document.getElementById('subscriberNewExpiry')
  const extensionError = document.getElementById('subscriberExtensionError')
  const confirmExtensionButton = document.getElementById('confirmExtendSubscriptionBtn')
  const confirmPauseButton = document.getElementById('confirmPauseSubscriptionBtn')
  const confirmCancelButton = document.getElementById('confirmCancelSubscriptionBtn')

  if (!subscriberSearch || !subscriberTableBody || !profileDrawer || !profileOverlay) return

  let activeSubscriberRow = null

  function setProfileText (id, value) {
    const element = document.getElementById(id)
    if (element) element.textContent = value
  }

  function updateSubscriptionActionButtons (row) {
    const status = (row.dataset.subscriptionStatus || '').toLowerCase()
    const isPaused = status === 'paused'
    const isCancelled = status === 'cancelled'

    if (pauseSubscriptionButton) {
      const label = pauseSubscriptionButton.querySelector('span')
      const icon = pauseSubscriptionButton.querySelector('i')
      if (label) label.textContent = isPaused ? 'Resume Subscription' : 'Pause Subscription'
      if (icon) icon.className = isPaused ? 'bi bi-play-circle' : 'bi bi-pause-circle'
      pauseSubscriptionButton.disabled = isCancelled
    }

    if (extendSubscriptionButton) extendSubscriptionButton.disabled = isCancelled
    if (cancelSubscriptionButton) cancelSubscriptionButton.disabled = isCancelled
  }

  function parseSubscriberDate (value) {
    const match = value.trim().match(/^(\d{1,2})\s+([A-Za-z]{3})\s+(\d{4})$/)
    if (!match) return null

    const months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec']
    const month = months.indexOf(match[2].toLowerCase())
    if (month < 0) return null

    const date = new Date(Number(match[3]), month, Number(match[1]))
    if (
      date.getFullYear() !== Number(match[3]) ||
      date.getMonth() !== month ||
      date.getDate() !== Number(match[1])
      ) return null

    return date
  }

  function formatSubscriberDate (date) {
    return date.toLocaleDateString('en-GB', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    })
  }

  function updateExtensionPreview () {
    if (!activeSubscriberRow || !extensionDaysInput || !newExpiryLabel || !confirmExtensionButton) return

    const expiry = parseSubscriberDate(activeSubscriberRow.cells[6].textContent)
    const days = Number(extensionDaysInput.value)
    const newExpiry = expiry && Number.isInteger(days) && days > 0
      ? new Date(expiry)
      : null

    if (newExpiry) newExpiry.setDate(newExpiry.getDate() + days)
    if (!newExpiry || Number.isNaN(newExpiry.getTime())) {
      if (extensionError) {
        extensionError.textContent = 'Enter a valid expiry date and a number of days greater than zero.'
        extensionError.hidden = false
      }
      newExpiryLabel.textContent = '—'
      confirmExtensionButton.disabled = true
      return
    }

    if (extensionError) {
      extensionError.textContent = ''
      extensionError.hidden = true
    }
    newExpiryLabel.textContent = formatSubscriberDate(newExpiry)
    confirmExtensionButton.disabled = false
  }

  function renderSubscriberProfile (row) {
    const cells = row.cells
    const customerName = cells[1].textContent.trim()
    const subscriptionStatus = row.dataset.subscriptionStatus || 'Active'

    setProfileText('subscriberProfileName', customerName)
    setProfileText('subscriberProfileId', cells[0].textContent.trim())
    setProfileText('subscriberProfileAvatar', customerName.split(/\s+/).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase())

    const profileStatus = document.getElementById('subscriberProfileStatus')
    if (profileStatus) {
      profileStatus.textContent = '● ' + subscriptionStatus
      profileStatus.classList.remove('status-active', 'status-trial', 'status-expired', 'status-expiring')
      const statusClasses = {
        active: 'status-active',
        trial: 'status-trial',
        expired: 'status-expired',
        expiring: 'status-expiring',
        paused: 'status-trial',
        cancelled: 'status-expired'
      }
      profileStatus.classList.add(statusClasses[subscriptionStatus.toLowerCase()] || 'status-trial')
    }
    updateSubscriptionActionButtons(row)
  }

  function closeSubscriberProfile () {
    profileDrawer.classList.remove('active')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }

  function openSubscriberProfile (button) {
    activeSubscriberRow = button.closest('tr')
    renderSubscriberProfile(activeSubscriberRow)

    profileDrawer.querySelectorAll('.profile-tab').forEach(tab => tab.classList.remove('active'))
    profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))
    const overviewTab = profileDrawer.querySelector('.profile-tab[data-tab="overview"]')
    const overviewContent = profileDrawer.querySelector('#tab-overview')
    if (overviewTab) overviewTab.classList.add('active')
    if (overviewContent) overviewContent.classList.add('active')

    profileDrawer.classList.add('active')
    profileOverlay.classList.add('active')
    document.body.style.overflow = 'hidden'
  }

  subscriberSearch.addEventListener('input', function () {
    const searchValue = this.value.toLowerCase()
    subscriberTableBody.querySelectorAll('tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(searchValue) ? '' : 'none'
    })
  })

  subscriberTableBody.addEventListener('click', function (event) {
    const row = event.target.closest('tr')
    if (!row || !subscriberTableBody.contains(row)) return

    const button = row.querySelector('.view-subscriber')
    if (button) openSubscriberProfile(button)
  })

  const closeButton = document.getElementById('closeSubscriberProfile')
  if (closeButton) closeButton.addEventListener('click', closeSubscriberProfile)
  profileOverlay.addEventListener('click', closeSubscriberProfile)

  profileDrawer.querySelectorAll('.profile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      profileDrawer.querySelectorAll('.profile-tab').forEach(item => item.classList.remove('active'))
      profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))
      tab.classList.add('active')
      const content = profileDrawer.querySelector('#tab-' + tab.dataset.tab)
      if (content) content.classList.add('active')
    })
  })

  function getSubscriberActionModal (element) {
    if (!window.bootstrap || !window.bootstrap.Modal) {
      console.error('Bootstrap Modal is unavailable.')
      return null
    }

    return window.bootstrap.Modal.getOrCreateInstance(element)
  }

  ;[
    extendSubscriptionModalElement,
    pauseSubscriptionModalElement,
    cancelSubscriptionModalElement
  ].forEach(function (modalElement) {
    if (!modalElement) return
    modalElement.addEventListener('hidden.bs.modal', function () {
      if (profileDrawer.classList.contains('active')) {
        document.body.style.overflow = 'hidden'
      }
    })
  })

  if (extendSubscriptionButton && extendSubscriptionModalElement) {
    extendSubscriptionButton.addEventListener('click', function () {
      if (!activeSubscriberRow || extendSubscriptionButton.disabled) return
      if (currentExpiryLabel) {
        currentExpiryLabel.textContent = activeSubscriberRow.cells[6].textContent.trim()
      }
      if (extensionDaysInput) extensionDaysInput.value = '7'
      updateExtensionPreview()

      const modal = getSubscriberActionModal(extendSubscriptionModalElement)
      if (modal) modal.show()
    })
  }

  if (extensionDaysInput) {
    extensionDaysInput.addEventListener('input', updateExtensionPreview)
  }

  if (confirmExtensionButton) {
    confirmExtensionButton.addEventListener('click', function () {
      if (!activeSubscriberRow || confirmExtensionButton.disabled || !newExpiryLabel) return

      const newExpiry = newExpiryLabel.textContent
      activeSubscriberRow.cells[6].textContent = newExpiry
      activeSubscriberRow.cells[7].textContent = newExpiry

      const expiryField = profileDrawer.querySelector('[data-subscriber-expiry]')
      const renewalField = profileDrawer.querySelector('[data-subscriber-renewal]')
      if (expiryField) expiryField.textContent = newExpiry
      if (renewalField) renewalField.textContent = newExpiry

      const modal = getSubscriberActionModal(extendSubscriptionModalElement)
      if (modal) modal.hide()
    })
  }

  if (pauseSubscriptionButton && pauseSubscriptionModalElement) {
    pauseSubscriptionButton.addEventListener('click', function () {
      if (!activeSubscriberRow || pauseSubscriptionButton.disabled) return

      if ((activeSubscriberRow.dataset.subscriptionStatus || '').toLowerCase() === 'paused') {
        activeSubscriberRow.dataset.subscriptionStatus =
          activeSubscriberRow.dataset.statusBeforePause || 'Active'
        delete activeSubscriberRow.dataset.statusBeforePause
        renderSubscriberProfile(activeSubscriberRow)
        return
      }

      const modal = getSubscriberActionModal(pauseSubscriptionModalElement)
      if (modal) modal.show()
    })
  }

  if (confirmPauseButton) {
    confirmPauseButton.addEventListener('click', function () {
      if (!activeSubscriberRow) return
      activeSubscriberRow.dataset.statusBeforePause =
        activeSubscriberRow.dataset.subscriptionStatus || 'Active'
      activeSubscriberRow.dataset.subscriptionStatus = 'Paused'
      renderSubscriberProfile(activeSubscriberRow)

      const modal = getSubscriberActionModal(pauseSubscriptionModalElement)
      if (modal) modal.hide()
    })
  }

  if (cancelSubscriptionButton && cancelSubscriptionModalElement) {
    cancelSubscriptionButton.addEventListener('click', function () {
      if (!activeSubscriberRow || cancelSubscriptionButton.disabled) return

      const modal = getSubscriberActionModal(cancelSubscriptionModalElement)
      if (modal) modal.show()
    })
  }

  if (confirmCancelButton) {
    confirmCancelButton.addEventListener('click', function () {
      if (!activeSubscriberRow) return
      activeSubscriberRow.dataset.subscriptionStatus = 'Cancelled'
      delete activeSubscriberRow.dataset.statusBeforePause
      renderSubscriberProfile(activeSubscriberRow)

      const modal = getSubscriberActionModal(cancelSubscriptionModalElement)
      if (modal) modal.hide()
    })
  }

  const editProfileButton = document.getElementById('editSubscriberProfileBtn')
  if (editProfileButton && subscriberEditForm && subscriberEditModalElement) {
    editProfileButton.addEventListener('click', function () {
      if (!activeSubscriberRow) return
      if (!window.bootstrap || !window.bootstrap.Modal) {
        console.error('Bootstrap Modal is unavailable.')
        return
      }

      const cells = activeSubscriberRow.cells
      subscriberEditForm.elements.title.value = cells[1].textContent.trim()
      subscriberEditForm.elements.status.value = activeSubscriberRow.dataset.subscriptionStatus || 'Active'
      subscriberEditForm.elements.owner.value = cells[2].textContent.trim()
      subscriberEditForm.elements.note.value = activeSubscriberRow.dataset.internalNote || ''
      window.bootstrap.Modal.getOrCreateInstance(subscriberEditModalElement).show()
    })

    subscriberEditForm.addEventListener('submit', function (event) {
      event.preventDefault()
      if (!subscriberEditForm.reportValidity() || !activeSubscriberRow) return

      const cells = activeSubscriberRow.cells
      const title = subscriberEditForm.elements.title.value.trim()
      const status = subscriberEditForm.elements.status.value.trim()
      const owner = subscriberEditForm.elements.owner.value.trim()
      const note = subscriberEditForm.elements.note.value.trim()

      cells[1].querySelector('strong').textContent = title
      cells[2].textContent = owner
      activeSubscriberRow.dataset.subscriptionStatus = status
      activeSubscriberRow.dataset.internalNote = note
      renderSubscriberProfile(activeSubscriberRow)

      window.bootstrap.Modal.getOrCreateInstance(subscriberEditModalElement).hide()
    })
  }
})

// ===================== ADMIN TEAM PAGE =====================

document.addEventListener('DOMContentLoaded', function () {
  const adminTeamPage = document.querySelector('.admin-team-page')
  const leadsTableBody = document.getElementById('leadsTableBody')
  const profileDrawer = document.getElementById('profileDrawer')
  const profileOverlay = document.getElementById('profileOverlay')

  if (!adminTeamPage || !leadsTableBody || !profileDrawer || !profileOverlay) return

  function closeCustomerProfile () {
    profileDrawer.classList.remove('active')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }

  leadsTableBody.addEventListener('click', function (event) {
    const row = event.target.closest('tr')
    if (!row || !leadsTableBody.contains(row)) return

    const cells = row.cells
    const adminName = row.querySelector('.admin-team-contact strong').textContent.trim()
    const email = row.querySelector('.admin-team-contact small').textContent.trim()
    const role = cells[1].textContent.trim()
    const access = cells[2].textContent.trim()
    const lastLogin = cells[3].textContent.trim()
    const status = row.dataset.status === 'invited' ? 'Invited' : 'Active'

    const setText = (id, value) => {
      const element = document.getElementById(id)
      if (element) element.textContent = value || '—'
    }

    setText('profileAdminAvatar', row.querySelector('.admin-team-avatar').textContent.trim())
    setText('profileAdminName', adminName)
    setText('profileAdminId', row.dataset.adminId)

    const statusBadge = document.getElementById('profileAdminStatus')
    if (statusBadge) {
      statusBadge.className = 'status-badge ' + (status === 'Invited' ? 'status-trial' : 'status-active')
      statusBadge.textContent = ''
      const statusDot = document.createElement('i')
      statusDot.className = 'bi bi-circle-fill'
      statusDot.setAttribute('aria-hidden', 'true')
      statusBadge.appendChild(statusDot)
      statusBadge.appendChild(document.createTextNode(status))
    }

    setText('fieldAdminId', row.dataset.adminId)
    setText('fieldAdminName', adminName)
    setText('fieldAdminEmail', email)
    setText('fieldAdminRole', role)
    setText('fieldAdminAccess', access)
    setText('fieldAdminLastLogin', lastLogin)
    setText('fieldAdminStatus', status)

    profileDrawer.classList.add('active')
    profileOverlay.classList.add('active')
    document.body.style.overflow = 'hidden'
  })

  const closeProfileBtn = document.getElementById('closeProfile')
  if (closeProfileBtn) {
    closeProfileBtn.addEventListener('click', closeCustomerProfile)
  }

  profileOverlay.addEventListener('click', closeCustomerProfile)

  profileDrawer.querySelectorAll('.profile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      profileDrawer.querySelectorAll('.profile-tab').forEach(item => item.classList.remove('active'))
      profileDrawer.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))
      tab.classList.add('active')
      const tabContent = document.getElementById('tab-' + tab.dataset.tab)
      if (tabContent) tabContent.classList.add('active')
    })
  })
  const adminModal = document.getElementById('adminModal')
  const adminModalTitle = document.getElementById('adminModalTitle')
  const adminModalSubtitle = document.getElementById('adminModalSubtitle')

  if (adminModal && adminModalTitle && adminModalSubtitle) {
    adminModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget
      const mode = button.getAttribute('data-modal-mode')

      if (mode === 'edit') {
        adminModalTitle.textContent = 'Edit Admin Profile'
        adminModalSubtitle.textContent = 'Update the selected record.'
      } else {
        adminModalTitle.textContent = 'Add Admin'
        adminModalSubtitle.textContent = 'Invite a new team member.'
      }
    })
  }
})

// ===================== NOTIFICATION PAGE =====================

document.addEventListener('DOMContentLoaded', function () {
  const search = document.getElementById('notificationSearch')
  const statusFilter = document.getElementById('notificationStatusFilter')
  const tableBody = document.getElementById('notificationTableBody')
  const drawer = document.getElementById('notificationProfileDrawer')
  const overlay = document.getElementById('notificationProfileOverlay')
  const closeButton = document.getElementById('closeNotificationProfile')
  const createForm = document.getElementById('createNotificationForm')
  const editForm = document.getElementById('editNotificationForm')

  if (!search || !statusFilter || !tableBody || !drawer || !overlay) return

  const createModal = bootstrap.Modal.getOrCreateInstance(
    document.getElementById('createNotificationModal')
  )
  const editModal = bootstrap.Modal.getOrCreateInstance(
    document.getElementById('editNotificationModal')
  )

  // Ensure backdrop is removed when modal is hidden
  const createModalElement = document.getElementById('createNotificationModal')
  const editModalElement = document.getElementById('editNotificationModal')

  if (createModalElement) {
    createModalElement.addEventListener('hidden.bs.modal', function () {
      document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.remove()
      })
      document.body.style.overflow = ''
      document.body.classList.remove('modal-open')
    })
  }

  if (editModalElement) {
    editModalElement.addEventListener('hidden.bs.modal', function () {
      document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.remove()
      })
      document.body.style.overflow = ''
      document.body.classList.remove('modal-open')
    })
  }

  let lastTrigger = null
  let activeNotificationRow = null

  function filterNotifications () {
    const query = search.value.trim().toLowerCase()
    const status = statusFilter.value

    tableBody.querySelectorAll('tr').forEach(function (row) {
      const matchesQuery = row.textContent.toLowerCase().includes(query)
      const matchesStatus = status === 'all' || row.dataset.status === status
      row.hidden = !matchesQuery || !matchesStatus
    })
  }

  search.addEventListener('input', filterNotifications)
  statusFilter.addEventListener('change', filterNotifications)

  function setDetail (id, value) {
    const element = document.getElementById(id)
    if (element) element.textContent = value
  }

  function normalizeStatus (status) {
    return status.trim().toLowerCase()
  }

  function makeStatusBadge (status) {
    const badge = document.createElement('span')
    const icon = document.createElement('i')
    const isPending = normalizeStatus(status) === 'pending'
    badge.className = 'status-badge ' + (isPending ? 'status-expiring' : 'status-active')
    icon.className = 'bi bi-circle-fill'
    icon.setAttribute('aria-hidden', 'true')
    badge.appendChild(icon)
    badge.appendChild(document.createTextNode(status))
    return badge
  }

  function makeViewButton (id, initials, notes) {
    const button = document.createElement('button')
    const icon = document.createElement('i')
    button.className = 'view-customer'
    button.type = 'button'
    button.setAttribute('aria-label', 'View notification ' + id)
    button.dataset.initials = initials
    button.dataset.notes = notes
    icon.className = 'bi bi-eye'
    icon.setAttribute('aria-hidden', 'true')
    button.appendChild(icon)
    return button
  }

  function getNextId () {
    let highestId = 0
    tableBody.querySelectorAll('tr').forEach(function (row) {
      const match = row.cells[0].textContent.match(/NOT-(\d+)/i)
      if (match) {
        highestId = Math.max(highestId, Number(match[1]))
      }
    })
    return 'NOT-' + (highestId + 1)
  }

  function formatDate (dateValue) {
    const parts = dateValue.split('-')
    const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]))
    return date.toLocaleDateString('en-GB', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    })
  }

  function getInitials (name) {
    return name.trim().slice(0, 2).toUpperCase()
  }

  function addNotification (data) {
    const id = getNextId()
    const initials = getInitials(data.name)
    const row = document.createElement('tr')
    row.dataset.status = 'pending'

    const idCell = row.insertCell()
    const idLabel = document.createElement('strong')
    idLabel.className = 'notification-id'
    idLabel.textContent = id
    idCell.appendChild(idLabel)

    const nameCell = row.insertCell()
    const nameLabel = document.createElement('span')
    const typeLabel = document.createElement('span')
    nameLabel.className = 'notification-name'
    nameLabel.textContent = data.name
    typeLabel.className = 'notification-type'
    typeLabel.textContent = 'Campaign'
    nameCell.appendChild(nameLabel)
    nameCell.appendChild(typeLabel)

    row.insertCell().textContent = data.owner
    row.insertCell().textContent = formatDate(data.date)
    row.insertCell().textContent = '1 record'
    row.insertCell().textContent = 'Just now'
    row.insertCell().appendChild(makeStatusBadge('Pending'))
    row.insertCell().appendChild(makeViewButton(id, initials, data.notes))
    tableBody.prepend(row)
  }

  function closeProfile () {
    drawer.classList.remove('active')
    overlay.classList.remove('active')
    drawer.setAttribute('aria-hidden', 'true')
    document.body.style.overflow = ''

    if (lastTrigger && !lastTrigger.closest('tr').hidden) {
      lastTrigger.focus()
    }
  }

  function openProfile (button) {
    const row = button.closest('tr')
    const cells = row.cells
    const id = cells[0].textContent.trim()
    const name = cells[1].querySelector('.notification-name').textContent.trim()
    const type = cells[1].querySelector('.notification-type').textContent.trim()
    const owner = cells[2].textContent.trim()
    const date = cells[3].textContent.trim()
    const value = cells[4].textContent.trim()
    const updated = cells[5].textContent.trim()
    const status = cells[6].textContent.trim()

    activeNotificationRow = row
    lastTrigger = button
    setDetail('notificationProfileAvatar', button.dataset.initials || getInitials(name))
    setDetail('notificationProfileName', name)
    setDetail('notificationProfileId', id)
    setDetail('notificationDetailId', id)
    setDetail('notificationDetailName', name)
    setDetail('notificationDetailType', type)
    setDetail('notificationDetailOwner', owner)
    setDetail('notificationDetailDate', date)
    setDetail('notificationDetailValue', value)
    setDetail('notificationDetailUpdated', updated)
    setDetail('notificationDetailStatus', status)
    setDetail('notificationActivityDate', date)
    setDetail('notificationActivityUpdated', updated)
    setDetail(
      'notificationNotesText',
      button.dataset.notes || 'No notes have been added.'
    )

    const profileStatus = document.getElementById('notificationProfileStatus')
    const statusBadge = makeStatusBadge(status)
    profileStatus.className = statusBadge.className + ' notification-profile-status'
    profileStatus.textContent = status
    profileStatus.prepend(statusBadge.firstChild)

    drawer.querySelectorAll('[role="tab"]').forEach(function (tab) {
      const selected = tab.dataset.tab === 'overview'
      tab.classList.toggle('active', selected)
      tab.setAttribute('aria-selected', String(selected))
    })
    drawer.querySelectorAll('[role="tabpanel"]').forEach(function (panel) {
      const selected = panel.id === 'notificationOverviewPanel'
      panel.classList.toggle('active', selected)
      panel.hidden = !selected
    })

    drawer.classList.add('active')
    overlay.classList.add('active')
    drawer.setAttribute('aria-hidden', 'false')
    document.body.style.overflow = 'hidden'
    closeButton.focus()
  }

  tableBody.addEventListener('click', function (event) {
    const row = event.target.closest('tr')
    if (!row || !tableBody.contains(row)) return

    const button = event.target.closest('.view-customer') || row.querySelector('.view-customer')
    if (button) {
      openProfile(button)
    }
  })

  function selectProfileTab (tab) {
    const selectedTab = tab.dataset.tab
    drawer.querySelectorAll('[role="tab"]').forEach(function (item) {
      const selected = item === tab
      item.classList.toggle('active', selected)
      item.setAttribute('aria-selected', String(selected))
    })
    drawer.querySelectorAll('[role="tabpanel"]').forEach(function (panel) {
      const selected = panel.id === 'notification' + selectedTab.charAt(0).toUpperCase() + selectedTab.slice(1) + 'Panel'
      panel.classList.toggle('active', selected)
      panel.hidden = !selected
    })
  }

  drawer.querySelectorAll('[role="tab"]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      selectProfileTab(tab)
    })
  })

  const createNotificationButton = document.getElementById('createNotificationButton')
  if (createNotificationButton) {
    createNotificationButton.addEventListener('click', function () {
      createForm.reset()
      createModal.show()
    })
  }

  if (createForm) {
    createForm.addEventListener('submit', function (event) {
      event.preventDefault()
      if (!createForm.reportValidity()) {
        return
      }

      addNotification({
        name: createForm.elements.namedItem('name').value.trim(),
        owner: createForm.elements.namedItem('owner').value.trim(),
        date: createForm.elements.namedItem('date').value,
        notes: createForm.elements.namedItem('notes').value.trim()
      })
      createModal.hide()
      filterNotifications()
    })
  }

  const editNotificationButton = document.getElementById('editNotificationButton')
  if (editNotificationButton) {
    editNotificationButton.addEventListener('click', function () {
      if (!activeNotificationRow || !lastTrigger) {
        return
      }

      const cells = activeNotificationRow.cells
      editForm.elements.namedItem('name').value =
        cells[1].querySelector('.notification-name').textContent.trim()
      editForm.elements.namedItem('status').value = cells[6].textContent.trim()
      editForm.elements.namedItem('owner').value = cells[2].textContent.trim()
      editForm.elements.namedItem('note').value = lastTrigger.dataset.notes || ''
      closeProfile()
      editModal.show()
    })
  }

  if (editForm) {
    editForm.addEventListener('submit', function (event) {
      event.preventDefault()
      if (!editForm.reportValidity() || !activeNotificationRow || !lastTrigger) {
        return
      }

      const name = editForm.elements.namedItem('name').value.trim()
      const status = editForm.elements.namedItem('status').value.trim()
      const owner = editForm.elements.namedItem('owner').value.trim()
      const note = editForm.elements.namedItem('note').value.trim()
      const cells = activeNotificationRow.cells
      const nameLabel = cells[1].querySelector('.notification-name')
      nameLabel.textContent = name
      cells[2].textContent = owner
      cells[5].textContent = 'Just now'
      cells[6].textContent = ''
      cells[6].appendChild(makeStatusBadge(status))
      activeNotificationRow.dataset.status = normalizeStatus(status)
      lastTrigger.setAttribute('aria-label', 'View notification ' + cells[0].textContent.trim())
      lastTrigger.dataset.initials = getInitials(name)
      lastTrigger.dataset.notes = note
      editModal.hide()
      filterNotifications()
    })
  }

  if (closeButton) {
    closeButton.addEventListener('click', closeProfile)
  }
  overlay.addEventListener('click', closeProfile)
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && drawer.classList.contains('active')) {
      closeProfile()
    }
  })
})

// ===================== SUPPORT TICKET PAGE =====================

document.addEventListener('DOMContentLoaded', function () {
  const ticketDrawer = document.getElementById('ticketDetailsDrawer')
  const ticketOverlay = document.getElementById('ticketDrawerOverlay')
  const ticketTableBody = document.getElementById('ticketTableBody')

  if (!ticketDrawer || !ticketOverlay || !ticketTableBody) return

  function openTicketDrawer (row) {
    const ticketId = row.querySelector('.ticket-id').textContent.trim()
    const customerName = row.querySelector('.ticket-customer').textContent.trim()
    const rowStatus = row.querySelector('.ticket-status')
    const drawerAvatar = document.getElementById('drawerAvatar')
    const drawerBusiness = document.getElementById('drawerBusiness')
    const drawerTicketId = document.getElementById('drawerTicketId')
    const drawerStatus = document.getElementById('drawerStatus')

    if (drawerAvatar) drawerAvatar.textContent = customerName.slice(0, 2).toUpperCase()
    if (drawerBusiness) drawerBusiness.textContent = customerName
    if (drawerTicketId) drawerTicketId.textContent = ticketId
    if (drawerStatus && rowStatus) {
      drawerStatus.className = rowStatus.className
      drawerStatus.replaceChildren(
        document.createElement('span'),
        document.createTextNode(' ' + rowStatus.textContent.trim())
      )
    }

    document.querySelectorAll('.drawer-tab').forEach(tab => {
      tab.classList.toggle('active', tab.dataset.tab === 'conversation')
    })

    document.querySelectorAll('.drawer-tab-content').forEach(content => {
      content.classList.toggle('active', content.id === 'conversationTab')
    })

    const newReplies = document.getElementById('newReplies')
    const ticketReply = document.getElementById('ticketReply')
    if (newReplies) newReplies.innerHTML = ''
    if (ticketReply) ticketReply.value = ''

    ticketDrawer.classList.add('open')
    ticketOverlay.classList.add('show')
    document.body.style.overflow = 'hidden'
  }

  ticketTableBody.addEventListener('click', function (event) {
    const row = event.target.closest('tr')
    if (row && ticketTableBody.contains(row)) {
      openTicketDrawer(row)
    }
  })

  function closeTicketDrawer () {
    ticketDrawer.classList.remove('open')
    ticketOverlay.classList.remove('show')
    document.body.style.overflow = ''
  }

  const closeTicketDrawerBtn = document.getElementById('closeTicketDrawer')
  if (closeTicketDrawerBtn) {
    closeTicketDrawerBtn.addEventListener('click', closeTicketDrawer)
  }

  ticketOverlay.addEventListener('click', closeTicketDrawer)

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeTicketDrawer()
    }
  })

  document.querySelectorAll('.drawer-tab').forEach(tab => {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.drawer-tab').forEach(item => {
        item.classList.remove('active')
      })

      document.querySelectorAll('.drawer-tab-content').forEach(item => {
        item.classList.remove('active')
      })

      this.classList.add('active')

      const tabContent = document.getElementById(this.dataset.tab + 'Tab')
      if (tabContent) tabContent.classList.add('active')
    })
  })

  const editTicketBtn = document.getElementById('editTicketBtn')
  if (editTicketBtn) {
    editTicketBtn.addEventListener('click', function () {
      closeTicketDrawer()
      const editModal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('editTicketModal')
      )
      if (editModal) editModal.show()
    })
  }
})

// ===================== LEADS & ENQUIRIES PAGE =====================

document.addEventListener('DOMContentLoaded', function () {
  const leadsPage = document.querySelector('.leads-page')
  const leadsTableBody = document.getElementById('leadsTableBody')
  const profileDrawer = document.getElementById('profileDrawer')
  const profileOverlay = document.getElementById('profileOverlay')

  if (!leadsPage || !leadsTableBody || !profileDrawer || !profileOverlay) return

  function closeCustomerProfile () {
    profileDrawer.classList.remove('active')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }

  leadsTableBody.addEventListener('click', function (event) {
    const row = event.target.closest('tr')
    if (
      !row ||
      !leadsTableBody.contains(row) ||
      !row.querySelector('.lead-contact') ||
      event.target.closest('select, button[type="submit"]')
      ) return

    const cells = row.querySelectorAll('td')
    const leadName = row.querySelector('.lead-contact strong').textContent.trim()
    const status = row.dataset.status
    const setText = (id, value) => {
      const element = document.getElementById(id)
      if (element) element.textContent = value || '—'
    }

    setText('profileAvatar', leadName.split(/\s+/).map(part => part.charAt(0)).slice(0, 2).join('').toUpperCase())
    setText('profileLeadName', leadName)
    setText('profileLeadId', cells[0].textContent.trim())

    const statusBadge = document.getElementById('profileLeadStatus')
    if (statusBadge) {
      statusBadge.className = 'lead-status ' + status.toLowerCase()
      statusBadge.textContent = ''
      statusBadge.appendChild(document.createElement('span'))
      statusBadge.appendChild(document.createTextNode(status))
    }

    setText('fieldLeadId', cells[0].textContent.trim())
    setText('fieldLeadName', leadName)
    setText('fieldLeadBusiness', row.querySelector('.lead-contact small').textContent.trim())
    setText('fieldLeadEmail', row.dataset.email)
    setText('fieldLeadPhone', row.dataset.phone)
    setText('fieldLeadSource', cells[2].textContent.trim())
    setText('fieldLeadPlan', cells[3].textContent.trim())
    setText('fieldLeadDate', cells[4].textContent.trim())
    setText('fieldLeadExecutive', cells[5].textContent.trim())
    setText('fieldLeadFollowup', cells[6].textContent.trim())
    setText('fieldLeadStatus', status)
    setText('fieldLeadMessage', row.dataset.message)

    profileDrawer.classList.add('active')
    profileOverlay.classList.add('active')
    document.body.style.overflow = 'hidden'
  })

  const closeProfileBtn = document.getElementById('closeProfile')
  if (closeProfileBtn) {
    closeProfileBtn.addEventListener('click', closeCustomerProfile)
  }
  profileOverlay.addEventListener('click', closeCustomerProfile)

  document.querySelectorAll('.profile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.profile-tab').forEach(item => item.classList.remove('active'))
      document.querySelectorAll('.profile-content').forEach(content => content.classList.remove('active'))
      tab.classList.add('active')
      const tabContent = document.getElementById('tab-' + tab.dataset.tab)
      if (tabContent) tabContent.classList.add('active')
    })
  })
})

// ===================== COUPONS & OFFERS PAGE =====================

document.addEventListener('DOMContentLoaded', function () {
  const customerModal = document.getElementById('customerModal')
  const customerModalTitle = document.getElementById('customerModalTitle')

  if (customerModal && customerModalTitle) {
    customerModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget
      const mode = button.getAttribute('data-modal-mode')

      if (mode === 'edit') {
        customerModalTitle.textContent = 'Edit Coupon'
      } else {
        customerModalTitle.textContent = 'Create Coupon'
      }
    })
  }
})

// =========================staff-user====================

document.addEventListener('DOMContentLoaded', function () {
  const leadsTableBody = document.getElementById('leadsTableBody')
  const profileDrawer = document.getElementById('profileDrawer')
  const profileOverlay = document.getElementById('profileOverlay')
  const staffForm = document.getElementById('staffForm')
  if (!leadsTableBody || !profileDrawer || !profileOverlay || !staffForm) return

  let activeStaffRow = null

  function closeStaffProfile () {
    profileDrawer.classList.remove('active')
    profileOverlay.classList.remove('active')
    document.body.style.overflow = ''
  }

  function setStaffText (id, value) {
    const element = document.getElementById(id)
    if (element) element.textContent = value || '—'
  }

  leadsTableBody.addEventListener('click', function (event) {
    const deleteButton = event.target.closest('.staff-delete-button')
    if (deleteButton) {
      const row = deleteButton.closest('tr')
      if (!row || !leadsTableBody.contains(row)) return

      const name = row.querySelector('.staff-contact strong').textContent.trim()
      if (!window.confirm('Delete staff member "' + name + '"?')) return

      if (activeStaffRow === row) {
        closeStaffProfile()
        activeStaffRow = null
      }
      row.remove()
      updateRecordCount()
      return
    }

    const toggle = event.target.closest('.staff-status-toggle')
    if (toggle) {
      const row = toggle.closest('tr')
      const active = toggle.classList.toggle('active')
      toggle.classList.toggle('inactive', !active)
      row.dataset.status = active ? 'active' : 'inactive'
      toggle.querySelector('.staff-status-text').textContent = active ? 'Active' : 'Inactive'
      toggle.setAttribute('aria-label', (active ? 'Deactivate ' : 'Activate ') + row.querySelector('.staff-contact strong').textContent.trim())
      if (activeStaffRow === row) setStaffText('fieldStaffStatus', active ? 'Active' : 'Inactive')
      updateRecordCount()
      return
    }

    const row = event.target.closest('tr')
    if (!row || !leadsTableBody.contains(row)) return

    activeStaffRow = row
    const name = row.querySelector('.staff-contact strong').textContent.trim()
    const email = row.querySelector('.staff-contact small').textContent.trim()
    const staffId = row.dataset.staffId
    const role = row.querySelector('.staff-role').textContent.trim()
    const status = row.dataset.status === 'inactive' ? 'Inactive' : 'Active'

    setStaffText('profileStaffAvatar', row.querySelector('.staff-avatar').textContent.trim())
    setStaffText('profileStaffName', name)
    setStaffText('profileStaffId', staffId)
    setStaffText('fieldStaffId', staffId)
    setStaffText('fieldStaffName', name)
    setStaffText('fieldStaffEmail', email)
    setStaffText('fieldStaffRole', role)
    setStaffText('fieldStaffStatus', status)
    setStaffText('fieldStaffLastLogin', staffId === 'STF-106' ? 'Today, 9:18 AM' : '—')

    const statusBadge = document.getElementById('profileStaffStatus')
    statusBadge.className = 'status-badge ' + (status === 'Active' ? 'status-active' : 'status-expired')
    statusBadge.innerHTML = '<i class="bi bi-circle-fill"></i>' + status

    profileDrawer.classList.add('active')
    profileOverlay.classList.add('active')
    document.body.style.overflow = 'hidden'
  })

  document.getElementById('closeProfile').addEventListener('click', closeStaffProfile)
  profileOverlay.addEventListener('click', closeStaffProfile)

  document.querySelectorAll('.profile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.profile-tab').forEach(function (item) { item.classList.remove('active'); })
      document.querySelectorAll('.profile-content').forEach(function (content) { content.classList.remove('active'); })
      tab.classList.add('active')
      document.getElementById('tab-' + tab.dataset.tab).classList.add('active')
    })
  })

  staffForm.addEventListener('submit', function (event) {
    event.preventDefault()

    const name = document.getElementById('staffFullName').value.trim()
    const email = document.getElementById('staffWorkEmail').value.trim()
    const role = document.getElementById('staffRole').value.trim()
    if (!name || !email || !role) return

    const initials = name.split(/\s+/).filter(Boolean).slice(0, 2).map(function (part) { return part.charAt(0).toUpperCase(); }).join('')
    const ids = Array.from(leadsTableBody.querySelectorAll('tr[data-staff-id]')).map(function (row) {
      return parseInt(row.dataset.staffId.replace(/\D/g, ''), 10)
    }).filter(Number.isFinite)
    const nextId = ids.length ? Math.max(...ids) + 1 : 101
    const row = document.createElement('tr')
    row.dataset.status = 'active'
    row.dataset.staffId = 'STF-' + nextId
    row.innerHTML = '<td><div class="staff-identity"><span class="staff-avatar">' + initials + '</span><span class="staff-contact"><strong>' + name + '</strong><small>' + email + '</small></span></div></td>'
      + '<td><strong class="staff-id">STF-' + nextId + '</strong></td>'
      + '<td><strong class="staff-role">' + role + '</strong></td>'
      + '<td><button class="staff-status-toggle active" type="button" aria-label="Deactivate ' + name + '"><span class="toggle-track"><span class="toggle-thumb"></span></span><span class="staff-status-text">Active</span></button></td>'
      + '<td><div class="staff-action-buttons"><button class="staff-delete-button" type="button" aria-label="Delete staff member"><i class="bi bi-trash"></i></button><button class="staff-view-button" type="button" aria-label="View ' + name + '"><i class="bi bi-eye"></i></button></div></td>'

    leadsTableBody.appendChild(row)
    staffForm.reset()
    bootstrap.Modal.getOrCreateInstance(document.getElementById('staffModal')).hide()
    updateRecordCount()
  })

  document.getElementById('cancelStaffBtn').addEventListener('click', function () { staffForm.reset(); })

  function applyStaffFilters () {
    const search = document.getElementById('staffSearch').value.trim().toLowerCase()
    const role = document.getElementById('staffRoleFilter').value
    const status = document.getElementById('staffStatusFilter').value

    leadsTableBody.querySelectorAll('tr').forEach(function (row) {
      const nameEmail = row.textContent.toLowerCase()
      const rowRole = row.querySelector('.staff-role').textContent.trim()
      const rowStatus = row.dataset.status
      const visible = (!search || nameEmail.includes(search))
        && (role === 'all' || rowRole === role)
        && (status === 'all' || rowStatus === status)
      row.style.display = visible ? '' : 'none'
    })
    updateRecordCount()
  }

  function updateRecordCount () {
    const visible = Array.from(leadsTableBody.querySelectorAll('tr')).filter(function (row) {
      return row.style.display !== 'none'
    }).length
    document.getElementById('leadRecordCount').textContent = 'Showing 1–' + visible + ' of ' + visible
  }

  document.getElementById('staffSearchBtn').addEventListener('click', applyStaffFilters)
  document.getElementById('staffSearch').addEventListener('keyup', function (event) {
    if (event.key === 'Enter') applyStaffFilters()
  })
  document.getElementById('staffRoleFilter').addEventListener('change', applyStaffFilters)
  document.getElementById('staffStatusFilter').addEventListener('change', applyStaffFilters)
  document.getElementById('staffRefreshBtn').addEventListener('click', function () {
    document.getElementById('staffSearch').value = ''
    document.getElementById('staffRoleFilter').value = 'all'
    document.getElementById('staffStatusFilter').value = 'all'
    applyStaffFilters()
  })

  document.getElementById('editStaffBtn').addEventListener('click', function () {
    if (!activeStaffRow) return

    closeStaffProfile()
    document.getElementById('editStaffName').value = activeStaffRow.querySelector('.staff-contact strong').textContent.trim()
    document.getElementById('editStaffEmail').value = activeStaffRow.querySelector('.staff-contact small').textContent.trim()
    document.getElementById('editStaffRole').value = activeStaffRow.querySelector('.staff-role').textContent.trim()

    bootstrap.Modal.getOrCreateInstance(document.getElementById('editStaffModal')).show()
  })

  document.getElementById('editStaffForm').addEventListener('submit', function (event) {
    event.preventDefault()
    if (!activeStaffRow) return

    const name = document.getElementById('editStaffName').value.trim()
    const email = document.getElementById('editStaffEmail').value.trim()
    const role = document.getElementById('editStaffRole').value.trim()
    if (!name || !email || !role) return

    activeStaffRow.querySelector('.staff-contact strong').textContent = name
    activeStaffRow.querySelector('.staff-contact small').textContent = email
    activeStaffRow.querySelector('.staff-role').textContent = role

    const initials = name.split(/\s+/).filter(Boolean).slice(0, 2).map(function (part) {
      return part.charAt(0).toUpperCase()
    }).join('')
    activeStaffRow.querySelector('.staff-avatar').textContent = initials

    bootstrap.Modal.getOrCreateInstance(document.getElementById('editStaffModal')).hide()
    document.getElementById('editStaffForm').reset()
  })
})
