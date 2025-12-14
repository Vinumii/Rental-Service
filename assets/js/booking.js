document.addEventListener('DOMContentLoaded', function() {
    console.log('Vehicle Data:', vehicleData);
    let intervalId;
    let priceRotationIndex = 0;
    let driverSliderInitialized = false;
    
    // Function to get available package prices
    function getAvailablePackages() {
        const packages = [];
        
        if (vehicleData.rentPrice > 0) 
            packages.push({ price: vehicleData.rentPrice, label: 'Self Drive' });
        
        if (vehicleData.hirePrice > 0) 
            packages.push({ price: vehicleData.hirePrice, label: 'With Driver' });
        
        if (vehicleData.weddingPrice > 0) 
            packages.push({ price: vehicleData.weddingPrice, label: 'Wedding Package' });
        
        if (vehicleData.package1000km > 0) 
            packages.push({ price: vehicleData.package1000km, label: '1000km Package' });
        
        if (vehicleData.package1month > 0) 
            packages.push({ price: vehicleData.package1month, label: '1 Month Package' });
        
        if (vehicleData.package3months > 0) 
            packages.push({ price: vehicleData.package3months, label: '3 Months Package' });
        
        return packages;
    }

    // Function to rotate prices
    function rotatePrices() {
        const packages = getAvailablePackages();
        if (packages.length === 0) return;

        const topPrice = document.getElementById('top-price');
        const topLabel = document.getElementById('top-price-label');
        
        // Only rotate if no package is selected
        if (!document.querySelector('input[name="select"]:checked')) {
            const currentPackage = packages[priceRotationIndex];
            topPrice.textContent = `LKR ${currentPackage.price}`;
            topLabel.textContent = currentPackage.label;
            
            // Move to next package or loop back
            priceRotationIndex = (priceRotationIndex + 1) % packages.length;
        }
    }

    // Start rotating prices
    function startPriceRotation() {
        const packages = getAvailablePackages();
        
        // If we have packages to rotate, start the interval
        if (packages.length > 0) {
            // Initial display
            rotatePrices();
            
            // Set interval for rotation
            intervalId = setInterval(rotatePrices, 3000);
        } else {
            // No packages available
            const topPrice = document.getElementById('top-price');
            const topLabel = document.getElementById('top-price-label');
            topPrice.textContent = 'LKR 0';
            topLabel.textContent = 'No packages available';
        }
    }

    // Convert booked dates to Flatpickr format
    const disabledRanges = bookedDates.map(range => ({
        from: range.from,
        to: range.to
    }));

    // Initialize date pickers with conflict prevention
    const fromPicker = flatpickr("#fromdate", {
        dateFormat: "d/m/Y",
        minDate: "today",
        disable: disabledRanges,
        onChange: function(selectedDates, dateStr) {
            const packageType = document.querySelector('input[name="select"]:checked')?.value;
            let minToDate = new Date(selectedDates[0]);
            minToDate.setDate(minToDate.getDate() + 1);
            
            toPicker.set("minDate", minToDate);
            updateDateConstraints();
            document.getElementById('pickupDate').textContent = dateStr;
            calculateTotal();
            updateDriverAvailability();
            
            // Automatically update drop date for fixed packages
            if (['1000km', '1month', '3month'].includes(packageType)) {
                updateDateConstraints();
            }
        }
    });

    const toPicker = flatpickr("#todate", {
        dateFormat: "d/m/Y",
        minDate: "today",
        disable: disabledRanges,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('dropoffDate').textContent = dateStr || '-';
            calculateTotal();
            updateDriverAvailability();
        }
    });

    // Style booked dates in red
    function styleBookedDates(instance) {
        setTimeout(() => {
            instance.daysContainer.querySelectorAll('.flatpickr-day').forEach(day => {
                if (day.classList.contains('disabled')) {
                    day.classList.add('booked-date');
                    day.title = 'Already booked - click for details';
                    
                    // Add click handler to show conflict details
                    day.addEventListener('click', function() {
                        showConflictDetails();
                    });
                }
            });
        }, 10);
    }

    function showConflictDetails() {
        const conflictList = bookedDates.map(range => 
            `- ${new Date(range.from).toLocaleDateString()} to ${new Date(range.to).toLocaleDateString()}`
        ).join('\n');
        
        alert(`Previously booked date ranges:\n${conflictList}\n\nAlready booked`);
    }

    // Start the price rotation
    startPriceRotation();

    // Package selection handling
    document.querySelectorAll('input[name="select"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.package-option').forEach(option => {
                option.style.borderColor = '#e0e0e0';
            });
            this.closest('.package-option').style.borderColor = '#007bff';
            clearInterval(intervalId);
            const value = this.value;
            updatePrices(value);
            updateOrderSummary(value);
            updateDateConstraints();
            updateDriverAvailability();
            
            // Driver selection visibility
            const driverSelection = document.getElementById('driverSelection');
            if (value === 'hire' || value === 'wedding') {
                driverSelection.style.display = 'block';
                
                // Initialize or refresh the slider
                if (!driverSliderInitialized) {
                    initDriverSlider();
                    driverSliderInitialized = true;
                } else {
                    $('.drivers-slider').slick('setPosition');
                }
            } else {
                driverSelection.style.display = 'none';
                $('#driverRow').hide();
            }
        });
    });

    // Initialize driver slider
    function initDriverSlider() {
        $('.drivers-slider').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: { slidesToShow: 3 }
                },
                {
                    breakpoint: 768,
                    settings: { slidesToShow: 2 }
                },
                {
                    breakpoint: 480,
                    settings: { slidesToShow: 1 }
                }
            ]
        });
    }

    // Update price displays
    function updatePrices(type) {
        const priceMap = {
            rent: vehicleData.rentPrice,
            hire: vehicleData.hirePrice,
            wedding: vehicleData.weddingPrice,
            '1000km': vehicleData.package1000km,
            '1month': vehicleData.package1month,
            '3month': vehicleData.package3months
        };

        const price = priceMap[type] || 0;
        const topPrice = document.getElementById('top-price');
        const topLabel = document.getElementById('top-price-label');

        topPrice.textContent = `LKR ${price}`;
        switch(type) {
            case 'rent': topLabel.textContent = 'Self Drive'; break;
            case 'hire': topLabel.textContent = 'With Driver'; break;
            case 'wedding': topLabel.textContent = 'Wedding Package'; break;
            case '1000km': topLabel.textContent = '1000km Package'; break;
            case '1month': topLabel.textContent = '1 Month Package'; break;
            case '3month': topLabel.textContent = '3 Months Package'; break;
        }
    }

    // Update order summary
    function updateOrderSummary(type) {
        const priceMap = {
            rent: vehicleData.rentPrice,
            hire: vehicleData.hirePrice,
            wedding: vehicleData.weddingPrice,
            '1000km': vehicleData.package1000km,
            '1month': vehicleData.package1month,
            '3month': vehicleData.package3months
        };

        const price = priceMap[type] || 0;
        const priceElement = document.querySelector('.price-highlight');
        if (priceElement) priceElement.textContent = `LKR ${price}`;
        
        const typeElement = document.getElementById('rentOrHire');
        if (typeElement) typeElement.textContent = type.charAt(0).toUpperCase() + type.slice(1);
    }

    // Date constraints based on package
    function updateDateConstraints() {
        const packageType = document.querySelector('input[name="select"]:checked')?.value;
        const fromDate = fromPicker.selectedDates[0];
        if (!packageType || !fromDate) return;

        let maxToDate, autoSetDate;
        switch(packageType) {
            case 'wedding':
                maxToDate = new Date(fromDate.getTime() + 7 * 86400000);
                toPicker.set('clickOpens', true);
                break;
            case '1000km':
                autoSetDate = new Date(fromDate);
                autoSetDate.setDate(autoSetDate.getDate() + 7);
                maxToDate = autoSetDate;
                toPicker.setDate(autoSetDate, true);
                toPicker.set('clickOpens', false);
                break;
            case '1month':
                autoSetDate = new Date(fromDate);
                autoSetDate.setMonth(autoSetDate.getMonth() + 1);
                maxToDate = autoSetDate;
                toPicker.setDate(autoSetDate, true);
                toPicker.set('clickOpens', false);
                break;
            case '3month':
                autoSetDate = new Date(fromDate);
                autoSetDate.setMonth(autoSetDate.getMonth() + 3);
                maxToDate = autoSetDate;
                toPicker.setDate(autoSetDate, true);
                toPicker.set('clickOpens', false);
                break;
            default:
                maxToDate = new Date(fromDate);
                maxToDate.setMonth(maxToDate.getMonth() + 3);
                toPicker.set('clickOpens', true);
                break;
        }

        toPicker.set('maxDate', maxToDate);
        document.getElementById('dropoffDate').textContent = toPicker.selectedDates[0] 
            ? toPicker.formatDate(toPicker.selectedDates[0], "d/m/Y") 
            : '-';
    }

    document.querySelectorAll('input[name="select"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Clear dates and reset UI
            fromPicker.clear();
            toPicker.clear();
            document.getElementById('pickupDate').textContent = '-';
            document.getElementById('dropoffDate').textContent = '-';
            
            // Update constraints
            updateDateConstraints();
            calculateTotal();
        });
    });

    // Calculate total price
    function calculateTotal() {
        const fromDate = fromPicker.selectedDates[0];
        const toDate = toPicker.selectedDates[0];
        const packageType = document.querySelector('input[name="select"]:checked')?.value;
        
        // Identify fixed-term packages
        const fixedTermPackages = ['1month', '3month', '1000km'];
        const isFixedTerm = fixedTermPackages.includes(packageType);
        
        // Reset display elements
        document.getElementById('packagePriceDisplay').textContent = 'LKR 0';
        document.getElementById('daysDisplay').textContent = '0 days';
        document.getElementById('calculationPrice').textContent = 'LKR 0';
        document.getElementById('calculationDays').textContent = '0 days';
        document.querySelector('.price-total').textContent = 'LKR 0';
        document.getElementById('total_price').value = 0;
        document.getElementById('totalDaysRow').style.display = 'none';
        document.getElementById('calculationRow').style.display = 'none';
        
        if (!fromDate || !toDate || !packageType) {
            return;
        }

        const timeDiff = toDate.getTime() - fromDate.getTime();
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) || 1;

        let price, mileageText, additionalText;

        switch(packageType) {
            case 'rent':
                price = vehicleData.rentPrice;
                mileageText = '100km/day';
                additionalText = `LKR ${vehicleData.additionalRent}/extra 1km`;
                break;
            case 'hire':
                price = vehicleData.hirePrice;
                mileageText = '100km/day';
                additionalText = `LKR ${vehicleData.additionalHire}/extra 1km`;
                break;
            case 'wedding':
                price = vehicleData.weddingPrice;
                mileageText = '100km/day';
                additionalText = `LKR ${vehicleData.additionalHire}/extra 1km`;
                break;
            case '1000km':
                price = vehicleData.package1000km;
                mileageText = '1000km total';
                additionalText = `LKR ${vehicleData.additionalRent}/extra 1km`;
                break;
            case '1month':
                price = vehicleData.package1month;
                mileageText = 'Unlimited';
                additionalText = 'No additional cost';
                break;
            case '3month':
                price = vehicleData.package3months;
                mileageText = 'Unlimited';
                additionalText = 'No additional cost';
                break;
            default:
                price = 0;
        }

        // Update package details
        document.getElementById('mileageValue').textContent = mileageText;
        document.getElementById('additionalCostValue').textContent = additionalText;

        // Update price display
        const totalPrice = isFixedTerm ? price : price * daysDiff;
        const dayText = daysDiff === 1 ? '1 day' : `${daysDiff} days`;
        
        // Always show package price
        document.getElementById('packagePriceDisplay').textContent = `LKR ${price.toLocaleString()}`;
        
        // For non-fixed packages
        if (!isFixedTerm) {
            document.getElementById('daysDisplay').textContent = dayText;
            document.getElementById('calculationPrice').textContent = `LKR ${price.toLocaleString()}`;
            document.getElementById('calculationDays').textContent = dayText;
            document.getElementById('totalDaysRow').style.display = 'flex';
            document.getElementById('calculationRow').style.display = 'flex';
        } 
        // For fixed-term packages
        else {
            document.getElementById('totalDaysRow').style.display = 'none';
            document.getElementById('calculationRow').style.display = 'none';
        }
        
        document.querySelector('.price-total').textContent = `LKR ${totalPrice.toLocaleString()}`;
        document.getElementById('total_price').value = totalPrice;
    }

    // Add event listeners to trigger calculation
    document.querySelectorAll('input[name="select"]').forEach(radio => {
        radio.addEventListener('change', calculateTotal);
    });

    // Initialize time picker
    const timePicker = flatpickr("#pickuptime", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        minuteIncrement: 30,
        defaultHour: 9,
        defaultMinute: 0,
        onChange: function(selectedDates, dateStr) {
            document.getElementById('pickupTimeDisplay').textContent = dateStr;
        }
    });

    // Location select handler
    document.getElementById('pickupoutlet').addEventListener('change', function() {
        document.getElementById('pickupOutletDisplay').textContent = this.value;
    });

    // Package details display
    document.querySelectorAll('input[name="select"]').forEach(radio => {
        radio.addEventListener('change', function () {
            // Reset all includes
            document.getElementById('standardIncludes').textContent = '-';
            document.getElementById('premiumIncludes').textContent = '-';
            
            const value = this.value;
            const isPremium = ['1000km', '1month', '3month'].includes(value);

            // Reset displays
            const resetValue = '-';
            document.getElementById('standardPrice').textContent = resetValue;
            document.getElementById('standardAdditional').textContent = resetValue;
            document.getElementById('premiumPrice').textContent = resetValue;
            document.getElementById('premiumAdditional').textContent = resetValue;
            document.getElementById('premiumAdditionalText').style.display = 'flex';

            try {
                if (isPremium) {
                    handlePremiumPackage(value);
                } else {
                    handleStandardPackage(value);
                }
                updateOrderSummary(value);
            } catch (error) {
                console.error('Error handling package:', error);
            }
        });
    });

    function handleStandardPackage(type) {
        let basePrice = 0;
        let additional = 0;
        let standardIncludes = '';

        if (type === 'rent') {
            basePrice = parseInt(vehicleData.rentPrice);
            additional = parseInt(vehicleData.additionalRent);
            standardIncludes = 'Vehicle only';
        } else if (type === 'hire') {
            basePrice = parseInt(vehicleData.hirePrice);
            additional = parseInt(vehicleData.additionalHire);
            standardIncludes = 'Fuel with driver';
        } else if (type === 'wedding') {
            basePrice = parseInt(vehicleData.weddingPrice);
            additional = parseInt(vehicleData.additionalHire);
            standardIncludes = 'Fuel, free vehicle decoration';
        }

        document.getElementById('standardPrice').textContent = basePrice.toLocaleString();
        document.getElementById('standardAdditional').textContent = additional.toLocaleString();
        document.getElementById('standardIncludes').textContent = standardIncludes;
    }

    function handlePremiumPackage(type) {
        let price = 0;
        let additional = 0;
        let premiumIncludes = '';

        // Hide all optional fields by default
        document.getElementById('dailyMileage').style.display = 'none';
        document.getElementById('unlimitedMileage').style.display = 'none';
        document.getElementById('noAdditionalCost').style.display = 'none';
        document.getElementById('premiumAdditionalText').style.display = 'flex';

        switch(type) {
            case '1000km':
                price = parseInt(vehicleData.package1000km);
                additional = parseInt(vehicleData.additionalRent);
                document.getElementById('dailyMileage').style.display = 'flex';
                premiumIncludes = 'Save your money';
                break;
            case '1month':
                price = parseInt(vehicleData.package1month);
                document.getElementById('unlimitedMileage').style.display = 'flex';
                document.getElementById('noAdditionalCost').style.display = 'flex';
                document.getElementById('premiumAdditionalText').style.display = 'none';
                premiumIncludes = 'Vehicle only';
                break;
            case '3month':
                price = parseInt(vehicleData.package3months);
                document.getElementById('unlimitedMileage').style.display = 'flex';
                document.getElementById('noAdditionalCost').style.display = 'flex';
                document.getElementById('premiumAdditionalText').style.display = 'none';
                premiumIncludes = 'Vehicle only';
                break;
        }

        document.getElementById('premiumPrice').textContent = price.toLocaleString();
        if(additional > 0) {
            document.getElementById('premiumAdditional').textContent = additional.toLocaleString();
        }
        document.getElementById('premiumIncludes').textContent = premiumIncludes;
    }

    const lockedPackages = {
        rent: vehicleData.rentPrice == 0,
        hire: vehicleData.hirePrice == 0,
        wedding: vehicleData.weddingPrice == 0,
        '1000km': vehicleData.package1000km == 0,
        '1month': vehicleData.package1month == 0,
        '3month': vehicleData.package3months == 0
    };

    document.querySelectorAll('input[name="select"]').forEach(radio => {
        const value = radio.value;
        if (lockedPackages[value]) {
            radio.disabled = true;
            const label = radio.closest('label');
            if (label) {
                label.style.opacity = "0.5";
                label.style.cursor = "not-allowed";
                label.title = "This package is not available for this vehicle.";
            }
        }
    });
    
    // Driver availability functions
    function updateDriverAvailability() {
        const fromDate = fromPicker.selectedDates[0];
        const toDate = toPicker.selectedDates[0];
        const packageType = document.querySelector('input[name="select"]:checked')?.value;
        
        if (!fromDate || !toDate || !packageType || !(packageType === 'hire' || packageType === 'wedding')) {
            return;
        }

        const from = fromDate.toISOString().split('T')[0];
        const to = toDate.toISOString().split('T')[0];
        
        // Fetch unavailable drivers
        fetch('get_unavailable_drivers.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({from, to})
        })
        .then(response => response.json())
        .then(unavailableDrivers => {
            document.querySelectorAll('.driver-card').forEach(card => {
                const driverId = parseInt(card.dataset.driverId);
                const isUnavailable = unavailableDrivers.includes(driverId);
                
                // Remove existing lock indicators
                card.querySelectorAll('.driver-locked').forEach(el => el.remove());
                
                if (isUnavailable) {
                    card.classList.add('locked');
                    card.style.opacity = "0.6";
                    card.style.cursor = "not-allowed";
                    
                    // Add lock badge
                    const lockBadge = document.createElement('div');
                    lockBadge.className = 'driver-locked';
                    lockBadge.innerHTML = '<i class="fas fa-lock"></i> Booked';
                    card.appendChild(lockBadge);
                } else {
                    card.classList.remove('locked');
                    card.style.opacity = "1";
                    card.style.cursor = "pointer";
                }
            });
        });
    }

    // Driver card click event
    document.addEventListener('click', function(e) {
        const driverCard = e.target.closest('.driver-card');
        if (!driverCard) return;
        
        if (driverCard.classList.contains('locked')) {
            alert('This driver is already booked for the selected dates. Please choose another driver.');
            return;
        }
        
        // Remove selection from all cards
        document.querySelectorAll('.driver-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Add selection to clicked card
        driverCard.classList.add('selected');
        
        // Update hidden fields
        const driverId = driverCard.dataset.driverId;
        const driverName = driverCard.dataset.driverName;
        document.getElementById('selected_driver_id').value = driverId;
        document.getElementById('selected_driver_name').value = driverName;
        
        // Update UI
        document.getElementById('selectedDriverName').textContent = driverName;
        document.getElementById('driverRow').style.display = 'flex';
    });

    // Form validation for driver selection
    document.querySelector('form').addEventListener('submit', function(e) {
        const packageType = document.querySelector('input[name="select"]:checked')?.value;
        if ((packageType === 'hire' || packageType === 'wedding') && 
            document.getElementById('selected_driver_id').value === '') {
            alert('Please select a driver for this package');
            e.preventDefault();
        }
    });

    // On page load, show driver section if appropriate
    const selectedPackage = document.querySelector('input[name="select"]:checked');
    if (selectedPackage && (selectedPackage.value === 'hire' || selectedPackage.value === 'wedding')) {
        document.getElementById('driverSelection').style.display = 'block';
        initDriverSlider();
        driverSliderInitialized = true;
        updateDriverAvailability();
    }
});