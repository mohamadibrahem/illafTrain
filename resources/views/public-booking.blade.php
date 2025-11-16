<x-guest-layout>
    <div class="max-w-2xl mx-auto mt-12 bg-white shadow rounded-lg p-8">
        <h1 class="text-2xl font-semibold mb-6 text-gray-900">Book an Appointment</h1>
        <p class="text-sm text-gray-600 mb-8">
            Fill out the form below and we will confirm your booking shortly. This form calls the public
            <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">POST /api/bookings</code> endpoint.
        </p>

        <form id="booking-form" class="space-y-6">
            <div>
                <label for="customer_name" class="block text-sm font-medium text-gray-700">Full name</label>
                <input id="customer_name" name="customer_name" type="text" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"/>
                <p class="mt-2 text-xs text-red-600" data-error="customer_name"></p>
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone number</label>
                <input id="phone" name="phone" type="tel" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"/>
                <p class="mt-2 text-xs text-red-600" data-error="phone"></p>
            </div>

            <div>
                <label for="booking_date" class="block text-sm font-medium text-gray-700">Booking date &amp; time</label>
                <input id="booking_date" name="booking_date" type="datetime-local" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"/>
                <p class="mt-2 text-xs text-red-600" data-error="booking_date"></p>
            </div>

            <div>
                <label for="service_type" class="block text-sm font-medium text-gray-700">Service type</label>
                <input id="service_type" name="service_type" type="text" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                       placeholder="e.g., Haircut, Consultation"/>
                <p class="mt-2 text-xs text-red-600" data-error="service_type"></p>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                <textarea id="notes" name="notes" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                          placeholder="Any special requests?"></textarea>
                <p class="mt-2 text-xs text-red-600" data-error="notes"></p>
            </div>

            <button type="submit"
                    class="w-full inline-flex justify-center rounded-md border border-transparent bg-amber-500 px-4 py-2 text-base font-medium shadow-sm hover:bg-amber-600 btn-outline-light focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:opacity-50">
                Submit booking
            </button>
        </form>
        <div id="alert" class="hidden mb-6 rounded border px-4 py-3 text-sm"></div>

    </div>

    <script>
        const form = document.getElementById('booking-form');
        const alertBox = document.getElementById('alert');

        function clearErrors() {
            document.querySelectorAll('[data-error]').forEach(el => {
                el.textContent = '';
            });
        }

        function showAlert(message, type = 'success') {
            alertBox.classList.remove('hidden', 'border-green-200', 'bg-green-50', 'text-green-800', 'border-red-200', 'bg-red-50', 'text-red-800');
            if (type === 'success') {
                alertBox.classList.add('border-green-200', 'bg-green-50', 'text-green-800');
            } else {
                alertBox.classList.add('border-red-200', 'bg-red-50', 'text-red-800');
            }
            alertBox.textContent = message;
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearErrors();
            alertBox.classList.add('hidden');

            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;

            const payload = {
                customer_name: form.customer_name.value,
                phone: form.phone.value,
                booking_date: form.booking_date.value ? new Date(form.booking_date.value).toISOString().slice(0, 19).replace('T', ' ') : '',
                service_type: form.service_type.value,
                notes: form.notes.value,
            };

            try {
                const response = await fetch('/api/bookings', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok) {
                    if (response.status === 422 && data.errors) {
                        Object.entries(data.errors).forEach(([field, messages]) => {
                            const target = document.querySelector(`[data-error="${field}"]`);
                            if (target) {
                                target.textContent = messages.join(' ');
                            }
                        });
                        showAlert('Please fix the highlighted errors.', 'error');
                    } else {
                        showAlert(data.message ?? 'Something went wrong. Please try again.', 'error');
                    }
                    return;
                }

                form.reset();
                showAlert('Booking submitted! We will confirm shortly.', 'success');
            } catch (error) {
                showAlert('Unable to submit booking right now. Please try again later.', 'error');
            } finally {
                submitButton.disabled = false;
            }
        });
    </script>
</x-guest-layout>
