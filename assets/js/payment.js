// Payment processing JavaScript for AI Platform

class PaymentProcessor {
    constructor() {
        this.stripePublicKey = null;
        this.payPalClientId = null;
        this.isInitialized = false;
    }

    async initialize() {
        try {
            // Load payment configurations
            const response = await fetch('/api/stripe-config.php?action=get_payment_methods');
            const data = await response.json();
            
            if (data.success) {
                this.paymentMethods = data.methods;
                this.isInitialized = true;
                
                // Initialize Stripe if card payments are enabled
                if (this.paymentMethods.card.enabled) {
                    await this.initializeStripe();
                }
                
                // Initialize PayPal if enabled
                if (this.paymentMethods.paypal.enabled) {
                    await this.initializePayPal();
                }
            }
        } catch (error) {
            console.error('Failed to initialize payment processor:', error);
            AIPlatform.showNotification('Payment system initialization failed', 'error');
        }
    }

    async initializeStripe() {
        try {
            // Load Stripe configuration
            const response = await fetch('/api/stripe-config.php?action=get_plans');
            const plansData = await response.json();
            
            if (plansData.success) {
                this.plans = plansData.plans;
                
                // Load Stripe.js (in production, use the real Stripe CDN)
                const script = document.createElement('script');
                script.src = 'https://js.stripe.com/v3/';
                script.onload = () => {
                    this.stripe = Stripe(this.stripePublicKey);
                    this.setupStripeElements();
                };
                document.head.appendChild(script);
            }
        } catch (error) {
            console.error('Failed to initialize Stripe:', error);
        }
    }

    setupStripeElements() {
        // Create Stripe Elements for card input
        const elements = this.stripe.elements({
            fonts: [{
                cssSrc: 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
                family: 'Inter',
            }],
            appearance: {
                theme: 'night',
                variables: {
                    colorBackground: '#1e293b',
                    colorText: '#ffffff',
                    colorDanger: '#ef4444',
                    colorPrimary: '#6366f1',
                    colorPrimaryText: '#ffffff',
                }
            }
        });

        // Create card element
        this.cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#ffffff',
                    '::placeholder': {
                        color: '#6b7280',
                    },
                },
            },
        });

        this.cardElement.mount('#card-element');
    }

    async initializePayPal() {
        // PayPal SDK initialization would go here
        console.log('PayPal initialization placeholder');
    }

    async processPayment(planId, paymentMethod) {
        const plan = this.plans.find(p => p.id == planId);
        if (!plan) {
            throw new Error('Invalid plan selected');
        }

        const amount = plan.price;
        const currency = 'usd';

        try {
            if (paymentMethod === 'card') {
                return await this.processStripePayment(planId, amount, currency);
            } else if (paymentMethod === 'paypal') {
                return await this.processPayPalPayment(planId, amount, currency);
            } else if (paymentMethod === 'bank') {
                return this.processBankTransfer(planId, amount);
            }
        } catch (error) {
            console.error('Payment processing error:', error);
            throw error;
        }
    }

    async processStripePayment(planId, amount, currency) {
        return new Promise((resolve, reject) => {
            // Create payment intent on server
            fetch('/api/stripe-config.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'create_payment_intent',
                    plan_id: planId,
                    amount: amount
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Confirm payment with client secret
                    this.stripe.confirmCardPayment(data.client_secret).then((result) => {
                        if (result.error) {
                            reject(new Error(result.error.message));
                        } else {
                            resolve({
                                success: true,
                                paymentIntent: result.paymentIntent
                            });
                        }
                    });
                } else {
                    reject(new Error(data.error || 'Payment failed'));
                }
            })
            .catch(error => reject(error));
        });
    }

    async processPayPalPayment(planId, amount, currency) {
        return new Promise((resolve, reject) => {
            // PayPal payment processing would go here
            // For demo, simulate PayPal flow
            console.log('Processing PayPal payment for plan:', planId, 'amount:', amount);
            
            // Show PayPal popup or redirect
            window.open(`https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=your-business-email&item_name=${encodeURIComponent('AI Platform ' + this.getPlanName(planId))}&amount=${amount}&currency_code=USD`, '_blank');
            
            // In real implementation, you would use PayPal SDK
            setTimeout(() => {
                resolve({ success: true, method: 'paypal' });
            }, 2000);
        });
    }

    processBankTransfer(planId, amount) {
        return new Promise((resolve, reject) => {
            // Bank transfer instructions
            const plan = this.getPlanName(planId);
            
            // Show bank transfer modal with instructions
            this.showBankTransferModal(plan, amount);
            
            resolve({ success: true, method: 'bank' });
        });
    }

    getPlanName(planId) {
        const plan = this.plans.find(p => p.id == planId);
        return plan ? plan.name : 'Unknown Plan';
    }

    showBankTransferModal(plan, amount) {
        // Create modal for bank transfer instructions
        const modal = document.createElement('div');
        modal.className = 'bank-transfer-modal';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Bank Transfer Instructions</h3>
                    <button class="modal-close" onclick="this.parentElement.parentElement.remove()">×</button>
                </div>
                <div class="modal-body">
                    <h4>Plan: ${plan}</h4>
                    <p><strong>Amount:</strong> $${amount.toFixed(2)}</p>
                    <div class="bank-details">
                        <h5>Bank Transfer Details:</h5>
                        <p><strong>Account Name:</strong> AI Platform Inc.</p>
                        <p><strong>Account Number:</strong> 1234567890</p>
                        <p><strong>Routing Number:</strong> 021000021</p>
                        <p><strong>Reference:</strong> ${this.generateReference()}</p>
                        <p><strong>Note:</strong> Please include your user ID and email in the transfer description.</p>
                    </div>
                    <div class="modal-actions">
                        <button class="btn btn-primary" onclick="this.confirmBankTransfer()">I've Sent the Transfer</button>
                        <button class="btn btn-outline" onclick="this.parentElement.parentElement.parentElement.remove()">Cancel</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
    }

    confirmBankTransfer() {
        // In real implementation, this would notify admin
        AIPlatform.showNotification('Bank transfer confirmation sent! We will process within 24-48 hours.', 'success');
        document.querySelector('.bank-transfer-modal').remove();
    }

    generateReference() {
        return 'BANK' + Date.now().toString(36).toUpperCase();
    }

    showPaymentLoader() {
        const loader = document.getElementById('payment-loader');
        if (loader) {
            loader.style.display = 'flex';
        }
    }

    hidePaymentLoader() {
        const loader = document.getElementById('payment-loader');
        if (loader) {
            loader.style.display = 'none';
        }
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    }
}

// Initialize payment processor when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.paymentProcessor = new PaymentProcessor();
    
    // Auto-initialize if payment form is present
    const paymentForm = document.getElementById('payment-form');
    if (paymentForm) {
        paymentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const planId = document.getElementById('plan-select').value;
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            try {
                window.paymentProcessor.showPaymentLoader();
                
                const result = await window.paymentProcessor.processPayment(planId, paymentMethod);
                
                if (result.success) {
                    // Redirect to success page
                    window.location.href = 'billing.php?status=success';
                } else {
                    throw new Error('Payment failed');
                }
            } catch (error) {
                window.paymentProcessor.hidePaymentLoader();
                AIPlatform.showNotification(error.message, 'error');
            }
        });
    }
});

// Export for use in other scripts
window.PaymentProcessor = PaymentProcessor;
