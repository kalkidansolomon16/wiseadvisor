<?php
include_once '../include/db_connect.php';
include_once '../include/functions.php';
include_once '../_m.class/cl_queries.php';
include_once '../_m.class/handler.php';
sec_session_start();
$q = new CL_QUERIES();
$h = new HANDLER();
if (empty($_SESSION['csrf_token']))
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<?php if (login_check($mysqli) == true) : ?>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST")
{
	if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token!");
    }

    $name = htmlspecialchars(trim($_POST['name']));
	$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
	$description = htmlspecialchars(trim($_POST['description']));
	$address = htmlspecialchars(trim($_POST['address']));
	$city = htmlspecialchars(trim($_POST['city']));
	$region = htmlspecialchars(trim($_POST['region']));
	$country = htmlspecialchars(trim($_POST['country']));
	$latlng = htmlspecialchars(trim($_POST['latlng']));
	$phone = htmlspecialchars(trim($_POST['phone']));

	// Sanitize and validate email
	$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
	if (!$email) {
	    die('Invalid email address.');
	}

	// Sanitize and validate website URL (optional: check if not empty first)
	$website = trim($_POST['website']);
	$website = $website ? filter_var($website, FILTER_VALIDATE_URL) : null;

	// Same for social media URLs
	$facebook_url  = trim($_POST['facebook_url']);
	$facebook_url  = $facebook_url ? filter_var($facebook_url, FILTER_VALIDATE_URL) : null;

	$instagram_url = trim($_POST['instagram_url']);
	$instagram_url = $instagram_url ? filter_var($instagram_url, FILTER_VALIDATE_URL) : null;

	$linkedin_url  = trim($_POST['linkedin_url']);
	$linkedin_url  = $linkedin_url ? filter_var($linkedin_url, FILTER_VALIDATE_URL) : null;

	$whatsapp_number = htmlspecialchars(trim($_POST['whatsapp_number']));


    
    $cover_image = $h->handle_file_upload($_FILES['cover_image']);

    if($q->add_organization($name, $category_id, $description, $address, $city, $region, $country, $latlng, $phone, $email, $website, $whatsapp_number, $facebook_url, $instagram_url, $linkedin_url, $cover_image,$_SESSION['user_id']))
    {
    	//unset($_SESSION['csrf_token']);
    	header("index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignLab">
	<meta name="robots" content="">
	
	<meta name="format-detection" content="telephone=no">
	
	<!-- Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- PAGE TITLE HERE -->
	<title>New Organization</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
	
    <link href="vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="vendor/chartist/css/chartist.min.css">
    <link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
   <link href="css/style.css" rel="stylesheet">
	<link href="https://cdn.lineicons.com/2.0/LineIcons.css" rel="stylesheet">

</head>
<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div id="main-wrapper">

        
        <?php
        include('includes/nav-header.php');
        ?>
       
       	<?php
        include('includes/header.php');
        ?>
        
        <?php
        include('includes/sidebar.php');
        ?>
        
       <div class="content-body">
            <div class="container-fluid">
				<div class="row page-titles mx-0">
				 	<div class="col-sm-6 p-md-0">
			            <div class="welcome-text">
			            	<h4>Hi, welcome back!</h4>
			            	<span><?php echo $_SESSION['username'];?></span>
			            </div>
			        </div>
			    </div>
		    <!-- row -->
		   	<div class="row">
		   		<div class="col-xl-8 col-lg-12">
		            <div class="card">
					    <div class="card-header">
					        <h4 class="card-title">Add new Organization</h4>
					    </div>
					    <div class="card-body">
					        <div class="basic-form">
					            <form method="POST" enctype="multipart/form-data">
					            	<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

									    <div class="row">
									        <div class="mb-3 col-md-6">
									            <label>Organization Name</label>
									            <input type="text" name="name" class="form-control" required>
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Category</label>
									            <select name="category_id" class="form-control">
									            	<option disabled selected>Select Category</option>
									            	<?php
									            	$categories = $q->get_categories();
									            	for($i=0;$i<count($categories);$i++)
									            	{
									            		?>
									            		<option value="<?php echo $categories[$i]['id']?>"><?php echo $categories[$i]['name']; ?></option>
									            		<?php
									            	}
									            	?>
									            </select>
									        </div>

									        <div class="mb-3 col-12">
									            <label>Description</label>
									            <textarea name="description" class="form-control" rows="3"></textarea>
									        </div>

									        <div class="mb-3 col-12">
									            <label>Address</label>
									            <input type="text" name="address" class="form-control">
									        </div>

									        <div class="mb-3 col-md-4">
									            <label>City</label>
									            <input type="text" name="city" class="form-control">
									        </div>

									        <div class="mb-3 col-md-4">
									            <label>Region</label>
									            <input type="text" name="region" class="form-control">
									        </div>

									        <div class="mb-3 col-md-4">
									            <label>Country</label>
									            <select id="country" name="country" class="form-control">
									                <option value="Afghanistan">Afghanistan</option>
									                <option value="Åland Islands">Åland Islands</option>
									                <option value="Albania">Albania</option>
									                <option value="Algeria">Algeria</option>
									                <option value="American Samoa">American Samoa</option>
									                <option value="Andorra">Andorra</option>
									                <option value="Angola">Angola</option>
									                <option value="Anguilla">Anguilla</option>
									                <option value="Antarctica">Antarctica</option>
									                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
									                <option value="Argentina">Argentina</option>
									                <option value="Armenia">Armenia</option>
									                <option value="Aruba">Aruba</option>
									                <option value="Australia">Australia</option>
									                <option value="Austria">Austria</option>
									                <option value="Azerbaijan">Azerbaijan</option>
									                <option value="Bahamas">Bahamas</option>
									                <option value="Bahrain">Bahrain</option>
									                <option value="Bangladesh">Bangladesh</option>
									                <option value="Barbados">Barbados</option>
									                <option value="Belarus">Belarus</option>
									                <option value="Belgium">Belgium</option>
									                <option value="Belize">Belize</option>
									                <option value="Benin">Benin</option>
									                <option value="Bermuda">Bermuda</option>
									                <option value="Bhutan">Bhutan</option>
									                <option value="Bolivia">Bolivia</option>
									                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
									                <option value="Botswana">Botswana</option>
									                <option value="Bouvet Island">Bouvet Island</option>
									                <option value="Brazil">Brazil</option>
									                <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
									                <option value="Brunei Darussalam">Brunei Darussalam</option>
									                <option value="Bulgaria">Bulgaria</option>
									                <option value="Burkina Faso">Burkina Faso</option>
									                <option value="Burundi">Burundi</option>
									                <option value="Cambodia">Cambodia</option>
									                <option value="Cameroon">Cameroon</option>
									                <option value="Canada">Canada</option>
									                <option value="Cape Verde">Cape Verde</option>
									                <option value="Cayman Islands">Cayman Islands</option>
									                <option value="Central African Republic">Central African Republic</option>
									                <option value="Chad">Chad</option>
									                <option value="Chile">Chile</option>
									                <option value="China">China</option>
									                <option value="Christmas Island">Christmas Island</option>
									                <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
									                <option value="Colombia">Colombia</option>
									                <option value="Comoros">Comoros</option>
									                <option value="Congo">Congo</option>
									                <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
									                <option value="Cook Islands">Cook Islands</option>
									                <option value="Costa Rica">Costa Rica</option>
									                <option value="Cote D'ivoire">Cote D'ivoire</option>
									                <option value="Croatia">Croatia</option>
									                <option value="Cuba">Cuba</option>
									                <option value="Cyprus">Cyprus</option>
									                <option value="Czech Republic">Czech Republic</option>
									                <option value="Denmark">Denmark</option>
									                <option value="Djibouti">Djibouti</option>
									                <option value="Dominica">Dominica</option>
									                <option value="Dominican Republic">Dominican Republic</option>
									                <option value="Ecuador">Ecuador</option>
									                <option value="Egypt">Egypt</option>
									                <option value="El Salvador">El Salvador</option>
									                <option value="Equatorial Guinea">Equatorial Guinea</option>
									                <option value="Eritrea">Eritrea</option>
									                <option value="Estonia">Estonia</option>
									                <option value="Ethiopia">Ethiopia</option>
									                <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
									                <option value="Faroe Islands">Faroe Islands</option>
									                <option value="Fiji">Fiji</option>
									                <option value="Finland">Finland</option>
									                <option value="France">France</option>
									                <option value="French Guiana">French Guiana</option>
									                <option value="French Polynesia">French Polynesia</option>
									                <option value="French Southern Territories">French Southern Territories</option>
									                <option value="Gabon">Gabon</option>
									                <option value="Gambia">Gambia</option>
									                <option value="Georgia">Georgia</option>
									                <option value="Germany">Germany</option>
									                <option value="Ghana">Ghana</option>
									                <option value="Gibraltar">Gibraltar</option>
									                <option value="Greece">Greece</option>
									                <option value="Greenland">Greenland</option>
									                <option value="Grenada">Grenada</option>
									                <option value="Guadeloupe">Guadeloupe</option>
									                <option value="Guam">Guam</option>
									                <option value="Guatemala">Guatemala</option>
									                <option value="Guernsey">Guernsey</option>
									                <option value="Guinea">Guinea</option>
									                <option value="Guinea-bissau">Guinea-bissau</option>
									                <option value="Guyana">Guyana</option>
									                <option value="Haiti">Haiti</option>
									                <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
									                <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
									                <option value="Honduras">Honduras</option>
									                <option value="Hong Kong">Hong Kong</option>
									                <option value="Hungary">Hungary</option>
									                <option value="Iceland">Iceland</option>
									                <option value="India">India</option>
									                <option value="Indonesia">Indonesia</option>
									                <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
									                <option value="Iraq">Iraq</option>
									                <option value="Ireland">Ireland</option>
									                <option value="Isle of Man">Isle of Man</option>
									                <option value="Israel">Israel</option>
									                <option value="Italy">Italy</option>
									                <option value="Jamaica">Jamaica</option>
									                <option value="Japan">Japan</option>
									                <option value="Jersey">Jersey</option>
									                <option value="Jordan">Jordan</option>
									                <option value="Kazakhstan">Kazakhstan</option>
									                <option value="Kenya">Kenya</option>
									                <option value="Kiribati">Kiribati</option>
									                <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
									                <option value="Korea, Republic of">Korea, Republic of</option>
									                <option value="Kuwait">Kuwait</option>
									                <option value="Kyrgyzstan">Kyrgyzstan</option>
									                <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
									                <option value="Latvia">Latvia</option>
									                <option value="Lebanon">Lebanon</option>
									                <option value="Lesotho">Lesotho</option>
									                <option value="Liberia">Liberia</option>
									                <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
									                <option value="Liechtenstein">Liechtenstein</option>
									                <option value="Lithuania">Lithuania</option>
									                <option value="Luxembourg">Luxembourg</option>
									                <option value="Macao">Macao</option>
									                <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
									                <option value="Madagascar">Madagascar</option>
									                <option value="Malawi">Malawi</option>
									                <option value="Malaysia">Malaysia</option>
									                <option value="Maldives">Maldives</option>
									                <option value="Mali">Mali</option>
									                <option value="Malta">Malta</option>
									                <option value="Marshall Islands">Marshall Islands</option>
									                <option value="Martinique">Martinique</option>
									                <option value="Mauritania">Mauritania</option>
									                <option value="Mauritius">Mauritius</option>
									                <option value="Mayotte">Mayotte</option>
									                <option value="Mexico">Mexico</option>
									                <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
									                <option value="Moldova, Republic of">Moldova, Republic of</option>
									                <option value="Monaco">Monaco</option>
									                <option value="Mongolia">Mongolia</option>
									                <option value="Montenegro">Montenegro</option>
									                <option value="Montserrat">Montserrat</option>
									                <option value="Morocco">Morocco</option>
									                <option value="Mozambique">Mozambique</option>
									                <option value="Myanmar">Myanmar</option>
									                <option value="Namibia">Namibia</option>
									                <option value="Nauru">Nauru</option>
									                <option value="Nepal">Nepal</option>
									                <option value="Netherlands">Netherlands</option>
									                <option value="Netherlands Antilles">Netherlands Antilles</option>
									                <option value="New Caledonia">New Caledonia</option>
									                <option value="New Zealand">New Zealand</option>
									                <option value="Nicaragua">Nicaragua</option>
									                <option value="Niger">Niger</option>
									                <option value="Nigeria">Nigeria</option>
									                <option value="Niue">Niue</option>
									                <option value="Norfolk Island">Norfolk Island</option>
									                <option value="Northern Mariana Islands">Northern Mariana Islands</option>
									                <option value="Norway">Norway</option>
									                <option value="Oman">Oman</option>
									                <option value="Pakistan">Pakistan</option>
									                <option value="Palau">Palau</option>
									                <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
									                <option value="Panama">Panama</option>
									                <option value="Papua New Guinea">Papua New Guinea</option>
									                <option value="Paraguay">Paraguay</option>
									                <option value="Peru">Peru</option>
									                <option value="Philippines">Philippines</option>
									                <option value="Pitcairn">Pitcairn</option>
									                <option value="Poland">Poland</option>
									                <option value="Portugal">Portugal</option>
									                <option value="Puerto Rico">Puerto Rico</option>
									                <option value="Qatar">Qatar</option>
									                <option value="Reunion">Reunion</option>
									                <option value="Romania">Romania</option>
									                <option value="Russian Federation">Russian Federation</option>
									                <option value="Rwanda">Rwanda</option>
									                <option value="Saint Helena">Saint Helena</option>
									                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
									                <option value="Saint Lucia">Saint Lucia</option>
									                <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
									                <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
									                <option value="Samoa">Samoa</option>
									                <option value="San Marino">San Marino</option>
									                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
									                <option value="Saudi Arabia">Saudi Arabia</option>
									                <option value="Senegal">Senegal</option>
									                <option value="Serbia">Serbia</option>
									                <option value="Seychelles">Seychelles</option>
									                <option value="Sierra Leone">Sierra Leone</option>
									                <option value="Singapore">Singapore</option>
									                <option value="Slovakia">Slovakia</option>
									                <option value="Slovenia">Slovenia</option>
									                <option value="Solomon Islands">Solomon Islands</option>
									                <option value="Somalia">Somalia</option>
									                <option value="South Africa">South Africa</option>
									                <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
									                <option value="Spain">Spain</option>
									                <option value="Sri Lanka">Sri Lanka</option>
									                <option value="Sudan">Sudan</option>
									                <option value="Suriname">Suriname</option>
									                <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
									                <option value="Swaziland">Swaziland</option>
									                <option value="Sweden">Sweden</option>
									                <option value="Switzerland">Switzerland</option>
									                <option value="Syrian Arab Republic">Syrian Arab Republic</option>
									                <option value="Taiwan">Taiwan</option>
									                <option value="Tajikistan">Tajikistan</option>
									                <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
									                <option value="Thailand">Thailand</option>
									                <option value="Timor-leste">Timor-leste</option>
									                <option value="Togo">Togo</option>
									                <option value="Tokelau">Tokelau</option>
									                <option value="Tonga">Tonga</option>
									                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
									                <option value="Tunisia">Tunisia</option>
									                <option value="Turkey">Turkey</option>
									                <option value="Turkmenistan">Turkmenistan</option>
									                <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
									                <option value="Tuvalu">Tuvalu</option>
									                <option value="Uganda">Uganda</option>
									                <option value="Ukraine">Ukraine</option>
									                <option value="United Arab Emirates">United Arab Emirates</option>
									                <option value="United Kingdom">United Kingdom</option>
									                <option value="United States">United States</option>
									                <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
									                <option value="Uruguay">Uruguay</option>
									                <option value="Uzbekistan">Uzbekistan</option>
									                <option value="Vanuatu">Vanuatu</option>
									                <option value="Venezuela">Venezuela</option>
									                <option value="Viet Nam">Viet Nam</option>
									                <option value="Virgin Islands, British">Virgin Islands, British</option>
									                <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
									                <option value="Wallis and Futuna">Wallis and Futuna</option>
									                <option value="Western Sahara">Western Sahara</option>
									                <option value="Yemen">Yemen</option>
									                <option value="Zambia">Zambia</option>
									                <option value="Zimbabwe">Zimbabwe</option>
									            </select>
									        </div>

									        <div class="mb-3 col-12">
									            <label>Lat/Lng</label>
									            <input type="text" name="latlng" class="form-control" placeholder="e.g. 9.01, 38.76">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Phone</label>
									            <input type="text" name="phone" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Email</label>
									            <input type="email" name="email" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Website</label>
									            <input type="url" name="website" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>WhatsApp Number</label>
									            <input type="text" name="whatsapp_number" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Facebook URL</label>
									            <input type="url" name="facebook_url" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Instagram URL</label>
									            <input type="url" name="instagram_url" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>LinkedIn URL</label>
									            <input type="url" name="linkedin_url" class="form-control">
									        </div>

									        <div class="mb-3 col-md-6">
									            <label>Cover Image</label>
									            <input type="file" name="cover_image" class="form-control">
									        </div>

									        <div class="mb-3 col-12">
									            <button type="submit" class="btn btn-primary">Add Organization</button>
									        </div>
									    </div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
   			</div>
		</div>
	</div>
    
    <script src="vendor/global/global.min.js"></script>
		<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="vendor/chart-js/chart.bundle.min.js"></script>
    <script src="js/custom.min.js"></script>
	<script src="js/deznav-init.js"></script>
	<!-- Apex Chart -->
		<script src="vendor/apexchart/apexchart.js"></script>
	
    <!-- Vectormap -->
	<!-- Chart piety plugin files -->
    <script src="vendor/peity/jquery.peity.min.js"></script>
	
    <!-- Chartist -->
    <script src="vendor/chartist/js/chartist.min.js"></script>
	
	<!-- Dashboard 1 -->
		<script src="js/dashboard/dashboard-1.js"></script>
	<!-- Svganimation scripts -->
	     <script src="vendor/svganimation/vivus.min.js"></script>
    <script src="vendor/svganimation/svg.animation.js"></script>
    
</body>
</html>
<?php else : ?>
<?php header("location:login.php"); ?>
<?php endif; ?>