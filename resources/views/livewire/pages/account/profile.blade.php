<div>
    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); padding: 5rem 2rem 3rem; position: relative; overflow: hidden;">
        <div style="content: ''; position: absolute; top: -50%; right: -10%; width: 600px; height: 600px; background: rgba(255, 107, 107, 0.1); border-radius: 50%;"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <h1 style="font-size: 3rem; font-weight: 800; color: #ffffff; margin-bottom: 1rem;">My <span style="background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Profile</span></h1>
            <p style="font-size: 1.1rem; color: #e0e0e0;">Manage your account information</p>
        </div>
    </section>

    <!-- Profile Content -->
    <section style="padding: 5rem 2rem; background: #f8f9fa;">
        <div class="container">
            <div class="row g-4">
                <!-- Profile Card -->
                <div class="col-lg-4">
                    <div style="background: white; border-radius: 20px; padding: 2.5rem; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08); text-align: center;">
                        <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #ff6b6b, #ff8787); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 700;">
                            JD
                        </div>
                        <h3 style="color: #1a1a2e; font-weight: 700; margin-bottom: 0.5rem;">John Doe</h3>
                        <p style="color: #666666; margin-bottom: 1.5rem;">john.doe@email.com</p>
                        <button style="width: 100%; padding: 0.7rem; background: linear-gradient(135deg, #1a1a2e, #ff6b6b); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: all 0.3s ease;">
                            <i class="fas fa-camera me-2"></i> Change Photo
                        </button>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="col-lg-8">
                    <div style="background: white; border-radius: 20px; padding: 2.5rem; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);">
                        <h4 style="color: #1a1a2e; font-weight: 700; margin-bottom: 2rem;">Account Information</h4>
                        
                        <form wire:submit.prevent="updateProfile">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label style="font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; display: block;">Full Name</label>
                                    <input type="text" value="John Doe" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 10px; font-weight: 500; transition: all 0.3s ease; outline: none;">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label style="font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; display: block;">Email</label>
                                    <input type="email" value="john.doe@email.com" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 10px; font-weight: 500; transition: all 0.3s ease; outline: none;">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label style="font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; display: block;">Phone</label>
                                    <input type="text" placeholder="+62 812-3456-7890" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 10px; font-weight: 500; transition: all 0.3s ease; outline: none;">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label style="font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; display: block;">Birthday</label>
                                    <input type="date" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 10px; font-weight: 500; transition: all 0.3s ease; outline: none;">
                                </div>
                                <div class="col-12 mb-4">
                                    <label style="font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; display: block;">Address</label>
                                    <textarea rows="3" placeholder="Your address..." style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 10px; font-weight: 500; transition: all 0.3s ease; outline: none; resize: vertical;"></textarea>
                                </div>
                            </div>

                            <button type="submit" style="padding: 0.9rem 2.5rem; background: linear-gradient(135deg, #ff6b6b, #ff8787); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        input:focus, textarea:focus {
            border-color: #ff6b6b !important;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.15);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
        }
    </style>
</div>
