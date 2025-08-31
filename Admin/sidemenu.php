<aside id="sidebar-left" class="sidebar-left">
				
				    <div class="sidebar-header">
				        <div class="sidebar-title">
				            Navigation
				        </div>
				        <div class="sidebar-toggle d-none d-md-block" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
				            <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
				        </div>
				    </div>
				
				    <div class="nano">
				        <div class="nano-content">
				            <nav id="menu" class="nav-main" role="navigation">
				            
				                <ul class="nav nav-main">
				                    <li>
				                        <a class="nav-link" href="manage-product.php">
				                            <i class="fas fa-home" aria-hidden="true"></i>
				                            <span>Dashboard</span>
				                        </a>                        
				                    </li>
				                    <li class="nav-parent nav-expanded nav-active">
				                        <a class="nav-link" href="#">
				                            <i class="fas fa-columns" aria-hidden="true"></i>
				                            <span>Product</span>
				                        </a>
				                        <ul class="nav nav-children">
				                            <li>
				                                <a class="nav-link" href="add-product.php">Add Product</a>
				                            </li>
				                            <li> <!-- class="nav-active" -->
				                                <a class="nav-link" href="manage-product.php">Manage Product</a>
				                            </li>
				                            
				                        </ul>
				                    </li>

				                    <li class="nav-parent nav-expanded nav-active">
				                        <a class="nav-link" href="#">
				                            <i class="fas fa-columns" aria-hidden="true"></i>
				                            <span>Category</span>
				                        </a>
				                        <ul class="nav nav-children">
				                            <li>
				                                <a class="nav-link" href="add-category.php">Add Category</a>
				                            </li>
				                            <li> <!-- class="nav-active" -->
				                                <a class="nav-link" href="manage-category.php">Manage Category</a>
				                            </li>
				                            
				                        </ul>
				                    </li>
				                    <li class="nav-parent nav-expanded nav-active">
				                        <a class="nav-link" href="#">
				                            <i class="fas fa-columns" aria-hidden="true"></i>
				                            <span>Sub Category</span>
				                        </a>
				                        <ul class="nav nav-children">
				                            <li>
				                                <a class="nav-link" href="add-subcategory.php">Add Sub Category</a>
				                            </li>
				                            <li> <!-- class="nav-active" -->
				                                <a class="nav-link" href="manage-subcategory.php">Manage Sub Category</a>
				                            </li>
				                            
				                        </ul>
				                    </li>
									 <li class="nav-parent nav-expanded nav-active">
				                        <a class="nav-link" href="#">
				                            <i class="fas fa-columns" aria-hidden="true"></i>
				                            <span>Orders</span>
				                        </a>
				                        <ul class="nav nav-children">
				                            <li>
				                                <a class="nav-link" href="orders.php">Orders</a>
				                            </li>
				                            <li> <!-- class="nav-active" -->
				                                <!-- <a class="nav-link" href="manage-subcategory.php">Manage Sub Category</a> -->
				                            </li>
				                            
				                        </ul>
				                    </li>
									<li class="nav-parent nav-expanded nav-active">
				                        <a class="nav-link" href="#">
				                            <i class="fas fa-columns" aria-hidden="true"></i>
				                            <span>NewsLetter</span>
				                        </a>
				                        <ul class="nav nav-children">
				                            <li>
				                                <a class="nav-link" href="manage-newsletter.php">Manage NewsLetter</a>
				                            </li>
				                            <li> <!-- class="nav-active" -->
				                                 <a class="nav-link" href="send-mail.php">Send Mail</a> 
				                            </li>
				                            
				                        </ul>
				                    </li>
				                    				                  
				                    				                    
				                </ul>
				            </nav>
				
				            <hr class="separator" />
				
				            
				        </div>
				
				        <script>
				            // Maintain Scroll Position
				            if (typeof localStorage !== 'undefined') {
				                if (localStorage.getItem('sidebar-left-position') !== null) {
				                    var initialPosition = localStorage.getItem('sidebar-left-position'),
				                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');
				                    
				                    sidebarLeft.scrollTop = initialPosition;
				                }
				            }
				        </script>
				        
				
				    </div>
				
				</aside>