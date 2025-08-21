                <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
                    <aside class="app-sidebar doc-sidebar">
                        <div class="app-sidebar__user clearfix">
                        <div class="dropdown user-pro-body">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM admin WHERE id='" . $_SESSION['id'] . "'");
                            while ($row = mysqli_fetch_array($query)) {
                                $img = htmlentities($row['profile_pic']);
                                $imgPath = (!empty($img)) ? "../profile/$img" : "../assets/images/faces/male/25.jpg";
                            ?>
                                <div>
                                    <a href="#" class="nav-link pr-0 leading-none user-img" data-toggle="dropdown">
                                        <img src="<?php echo $imgPath; ?>" alt="profile-img" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;" class="shadow">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                        <a class="dropdown-item" href="profile.php">
                                            <i class="dropdown-icon icon icon-user"></i> My Profile
                                        </a>
                                        <a class="dropdown-item" href="logout.php">
                                            <i class="dropdown-icon icon icon-power"></i> Log out
                                        </a>
                                    </div>
                                </div>
                    
                                <div class="user-info mt-1">
                                    <span style="font-size: 16px; font-weight: bold;">
                                        <?php echo htmlentities($row['first_name']); ?> <?php echo htmlentities($row['last_name']); ?>
                                    </span>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

					<ul class="side-menu">
						<li class="slide">
							<a class="side-menu__item" href="index.php"><i class="side-menu__icon fa fa-home"></i><span class="side-menu__label">Dashboard</span></a>
							
						</li>
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-users"></i><span class="side-menu__label">Users</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li><a class="slide-item" href="admin_users.php">Admin Users</a></li>
								<li><a class="slide-item" href="active_users.php">Active Users</a></li>
								<li><a class="slide-item" href="deactive_users.php">Deactive Users</a></li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-rocket"></i><span class="side-menu__label">Cources</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
							<li>
									<a href="cource.php" class="slide-item">Active Cources List</a>
							</li>
								<li>
									<a href="deactive_cource.php" class="slide-item">Deactive Cources List</a>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-video-camera"></i><span class="side-menu__label">Cources Lecture</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li>
									<a href="upload_video.php" class="slide-item">Add Lecture </a>
								</li>
								<li>
									<a href="videos.php" class="slide-item">Active Lecture List</a>
								</li>
								<li>
									<a href="deactive_videos.php" class="slide-item">Deactive Lecture List</a>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-book"></i><span class="side-menu__label">Books</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<!-- <li>
									<a href="chart-chartist.html" class="slide-item">Add Books </a>
								</li> -->
								 <li>
									<a href="books.php" class="slide-item">Active Book List</a>
								 </li>
								 <li>
									<a href="deactive_book.php" class="slide-item">Deactive Book List</a>
								 </li>
                              </ul>
						    </li>
                            <li class="slide">
							<a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-database"></i><span class="side-menu__label">Contant Pages</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<!-- <li>
									<a href="profile.html" class="slide-item">Banners</a>
								</li> -->
								<li>
									<a href="faq.php" class="slide-item">FAQS</a>
								</li>
								<li>
									<a href="policy.php" class="slide-item">Privacy policy</a>
								</li>
								<li>
									<a href="terms.php" class="slide-item">Terms and Conditions</a>
								</li>
								<li>
									<a href="refund_policy.php" class="slide-item">Refund Policy</a>
								</li>
								</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item"  href="enquiry.php"><i class="side-menu__icon fa fa-comment"></i><span class="side-menu__label">Inquiry</span></a>
							
						</li>
						
					</ul>
					<div class="app-sidebar-footer">
						
						<a href="profile.php">
							<span class="fa fa-user" aria-hidden="true"></span>
						</a>
						<!-- <a href="editprofile.html">
							<span class="fa fa-cog" aria-hidden="true"></span>
						</a> -->
						<a href="logout.php">
							<span class="fa fa-sign-in" aria-hidden="true"></span>
							</a>
						
					</div>
				</aside>
				<!-- Sidebar menu-->