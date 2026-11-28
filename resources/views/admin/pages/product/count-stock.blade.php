@extends('admin.layouts.master')

@section('title')
   Count Stock
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Stock Counts</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Count Stock</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action=""  enctype="multipart/form-data" method="POST">
                        <button type="submit" class="bv-hidden-submit"
                            style="display: none; width: 0px; height: 0px;"></button>
                      
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="warehouse">Warehouse *</label>
                                        <div class="select2-container form-control input-tip select" id="s2id_warehouse"
                                            style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)"
                                                class="select2-choice" tabindex="-1"> <span class="select2-chosen"
                                                    id="select2-chosen-1">Eurasia Supplies</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen1" class="select2-offscreen">Warehouse</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen1_search"
                                                        class="select2-offscreen">Warehouse</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-1" id="s2id_autogen1_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-1"> </ul>
                                            </div>
                                        </div><select name="warehouse" id="warehouse" class="form-control input-tip select"
                                            data-placeholder="Select Warehouse" required="required"
                                            style="width: 100%; display: none;" tabindex="-1" title=""
                                            data-original-title="Warehouse" data-bv-field="warehouse">
                                            <option value="0"></option>
                                            <option value="6">Azan Wholesale</option>
                                            <option value="7" selected="selected">Eurasia Supplies</option>
                                            <option value="8">Shop Eurasia Supplies</option>
                                            <option value="9">Eurasia SKS Shop</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="warehouse"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="date">Date *</label> <input type="text" name="date"
                                            value="14/11/2021 12:47" class="form-control input-tip" id="date"
                                            required="required" data-original-title="" title="" data-bv-field="date">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="ref">Reference</label> <input type="text" name="reference_no" value=""
                                            class="form-control input-tip" id="ref" data-original-title="" title="">
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <label>Type *</label>
                                    <div class="form-group">
                                        <div class="panel panel-default">
                                            <div class="panel-body">
                                                <div class="row">
                                                    <div class="col-xs-6 col-sm-2">
                                                        <div class="iradio_square-blue" aria-checked="false"
                                                            aria-disabled="false" style="position: relative;"><input
                                                                type="radio" class="checkbox type" value="full" name="type"
                                                                id="full" required="required" data-bv-field="type"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div>
                                                        <label for="full" class="padding05">
                                                            Full </label>
                                                    </div>
                                                    <div class="col-xs-6 col-sm-2">
                                                        <div class="iradio_square-blue" aria-checked="false"
                                                            aria-disabled="false" style="position: relative;"><input
                                                                type="radio" class="checkbox type" value="partial"
                                                                name="type" id="partial" data-bv-field="type"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div>
                                                        <label for="partial" class="padding05">
                                                            Partial </label>
                                                        <small class="help-block" data-bv-validator="notEmpty"
                                                            data-bv-for="type" data-bv-result="NOT_VALIDATED"
                                                            style="display: none;">Please enter/select a value</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12 partials" style="display:none;">
                                    <div class="well well-sm">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="brand">Brands</label>
                                                <div class="select2-container select2-container-multi form-control input-tip select"
                                                    id="s2id_brand" style="width:100%;" data-original-title="" title="">
                                                    <ul class="select2-choices">
                                                        <li class="select2-search-field"> <label for="s2id_autogen2"
                                                                class="select2-offscreen">Brands</label> <input type="text"
                                                                autocomplete="off" autocorrect="off" autocapitalize="off"
                                                                spellcheck="false" class="select2-input select2-default"
                                                                id="s2id_autogen2" placeholder="" style="width: 110%;">
                                                        </li>
                                                    </ul>
                                                    <div class="select2-drop select2-drop-multi select2-display-none">
                                                        <ul class="select2-results">
                                                            <li class="select2-no-results">No matches found</li>
                                                        </ul>
                                                    </div>
                                                </div><select name="brand[]" id="brand"
                                                    class="form-control input-tip select" data-placeholder="Select Brand"
                                                    style="width: 100%; display: none;" multiple="" tabindex="-1"
                                                    data-original-title="" title="">
                                                    <option value="1">Garnier</option>
                                                    <option value="2">Cerave</option>
                                                    <option value="4">The Body Shop</option>
                                                    <option value="5">OGX</option>
                                                    <option value="6">Neutrogena</option>
                                                    <option value="7">Herbal Essence</option>
                                                    <option value="8">Simple</option>
                                                    <option value="9">Eveline</option>
                                                    <option value="10">Clean N Clear</option>
                                                    <option value="11">Dove</option>
                                                    <option value="12">Superdrug</option>
                                                    <option value="13">The Ordinary</option>
                                                    <option value="14">Makeup Revolution</option>
                                                    <option value="15">MAC</option>
                                                    <option value="16">Johnsons</option>
                                                    <option value="17">Vaseline</option>
                                                    <option value="18">Jordana</option>
                                                    <option value="19">Rimmel</option>
                                                    <option value="20">Nior</option>
                                                    <option value="21">Wet N Wild</option>
                                                    <option value="22">W7</option>
                                                    <option value="23">Freeman</option>
                                                    <option value="24">Tresemme</option>
                                                    <option value="25">Victorias Secret</option>
                                                    <option value="26">Clearasil</option>
                                                    <option value="27">Some By Me</option>
                                                    <option value="28">Milani</option>
                                                    <option value="29">Marks &amp; Spencer</option>
                                                    <option value="30">Mill Creek</option>
                                                    <option value="35">Cetaphil</option>
                                                    <option value="36">Clinique</option>
                                                    <option value="37">Nivea</option>
                                                    <option value="38">Sunsilk</option>
                                                    <option value="39">Follow Me</option>
                                                    <option value="40">D Nee</option>
                                                    <option value="41">Natural World</option>
                                                    <option value="42">Nature Republic</option>
                                                    <option value="44">Maybilline</option>
                                                    <option value="45">RIBANA</option>
                                                    <option value="50">Sensodyne</option>
                                                    <option value="53">Palmars</option>
                                                    <option value="54">Fruiser</option>
                                                    <option value="56">date &amp; time's case</option>
                                                    <option value="58">ST'Ives</option>
                                                    <option value="59">L.A Girl</option>
                                                    <option value="60">innsfree</option>
                                                    <option value="61">SkinFood</option>
                                                    <option value="62">Banila Co</option>
                                                    <option value="63">Cosrx</option>
                                                    <option value="64">La'dor</option>
                                                    <option value="65">Missha</option>
                                                    <option value="66">Seba Med</option>
                                                    <option value="67">Biore</option>
                                                    <option value="68">B.</option>
                                                    <option value="69">Boots</option>
                                                    <option value="70">Alpecin</option>
                                                    <option value="71">Aveeno</option>
                                                    <option value="72">Tesco</option>
                                                    <option value="73">Soap &amp; Glory</option>
                                                    <option value="74">Morrisons</option>
                                                    <option value="75">L'Oreal</option>
                                                    <option value="76">XPEL</option>
                                                    <option value="77">wilko</option>
                                                    <option value="78">Pantene</option>
                                                    <option value="79">Watsons</option>
                                                    <option value="80">Pixi</option>
                                                    <option value="81">Cussons Carex</option>
                                                    <option value="82">Cien</option>
                                                    <option value="83">Durex</option>
                                                    <option value="84">OLAY</option>
                                                    <option value="85">Fun Time</option>
                                                    <option value="86">ColorMax</option>
                                                    <option value="87">Selsun Blue</option>
                                                    <option value="88">Bed Head Tigi</option>
                                                    <option value="89">Porcelana</option>
                                                    <option value="90">Eucerin</option>
                                                    <option value="91">Omni Natural</option>
                                                    <option value="92">Toni &amp; Guy</option>
                                                    <option value="93">Lacura</option>
                                                    <option value="94">O'Keeffe's</option>
                                                    <option value="95">Aquafresh</option>
                                                    <option value="96">Colgate</option>
                                                    <option value="97">Firefly</option>
                                                    <option value="98">Botanical Lab</option>
                                                    <option value="99">Vatika</option>
                                                    <option value="100">Brylcreem</option>
                                                    <option value="101">Ecotools</option>
                                                    <option value="102">John Frieda</option>
                                                    <option value="103">Bull Dog</option>
                                                    <option value="104">Radox</option>
                                                    <option value="105">Clubman Pinaud</option>
                                                    <option value="106">Fcuk</option>
                                                    <option value="107">Hugo Boss</option>
                                                    <option value="108">Lacoste</option>
                                                    <option value="109">Allure</option>
                                                    <option value="110">DermaV10</option>
                                                    <option value="111">Blue Magic</option>
                                                    <option value="112">So...? Sorry Not Sorry</option>
                                                    <option value="113">Tabac Original</option>
                                                    <option value="114">Palmolive</option>
                                                    <option value="115">Creightons</option>
                                                    <option value="116">Sanctuary</option>
                                                    <option value="117">Byphasse</option>
                                                    <option value="118">Wash &amp; Go</option>
                                                    <option value="119">Ecoco</option>
                                                    <option value="120">American Crew</option>
                                                    <option value="121">Sudocrem</option>
                                                    <option value="122">Queen Helene</option>
                                                    <option value="123">Shea Moisture</option>
                                                    <option value="124">DAX</option>
                                                    <option value="125">Beauty Formulas</option>
                                                    <option value="126">Pert</option>
                                                    <option value="127">Irish Spring</option>
                                                    <option value="128">Head &amp; Shoulders</option>
                                                    <option value="129">Suave</option>
                                                    <option value="130">E45</option>
                                                    <option value="131">Nuage</option>
                                                    <option value="132">Elizabeth Arden</option>
                                                    <option value="133">NYX</option>
                                                    <option value="134">Jergens</option>
                                                    <option value="135">Gillette</option>
                                                    <option value="136">Asda</option>
                                                    <option value="137">Yardley</option>
                                                    <option value="138">sCOSMETICS</option>
                                                    <option value="139">Sanex</option>
                                                    <option value="140">Dr. Davey</option>
                                                    <option value="141">Nutmeg</option>
                                                    <option value="142">Pampered</option>
                                                    <option value="143">Mother Care</option>
                                                    <option value="144">Sainsbury's</option>
                                                    <option value="145">Nature Spell</option>
                                                    <option value="146">Parodontax</option>
                                                    <option value="147">Inecto Naturals</option>
                                                    <option value="148">Cathy Doll</option>
                                                    <option value="149">Listerine</option>
                                                    <option value="150">Bioderma</option>
                                                    <option value="151">Calvin Klein</option>
                                                    <option value="152">Lifebuoy</option>
                                                    <option value="153">KTC</option>
                                                    <option value="154">Pears</option>
                                                    <option value="155">Alberto Balsam</option>
                                                    <option value="156">Anchuyt</option>
                                                    <option value="157">3DAMO</option>
                                                    <option value="158">Pibamy</option>
                                                    <option value="159">Cotton Tree</option>
                                                    <option value="160">Imperial Leather</option>
                                                    <option value="161">Minox</option>
                                                    <option value="162">Freyias</option>
                                                    <option value="163">AR</option>
                                                    <option value="164">Ginvera</option>
                                                    <option value="165">Malibu</option>
                                                    <option value="166">Berry Plus</option>
                                                    <option value="167">Vichy</option>
                                                    <option value="168">Dr. Organic</option>
                                                    <option value="169">Pond's</option>
                                                    <option value="170">Astral</option>
                                                    <option value="171">Bio-Oil</option>
                                                    <option value="172">Revlon</option>
                                                    <option value="173">Lubriderm</option>
                                                    <option value="174">Just For Me</option>
                                                    <option value="175">Veet</option>
                                                    <option value="176">Aztec Secret</option>
                                                    <option value="177">ORS</option>
                                                    <option value="178">Nair</option>
                                                    <option value="179">Groovy</option>
                                                    <option value="180">Bell's</option>
                                                    <option value="181">Piz Buin</option>
                                                    <option value="182">Tiana</option>
                                                    <option value="183">Streax</option>
                                                    <option value="184">Coconut Merchant</option>
                                                    <option value="185">Pei Mei</option>
                                                    <option value="186">Aichun Beauty</option>
                                                    <option value="187">By My Beard</option>
                                                    <option value="188">Drmeinaier</option>
                                                    <option value="189">Creme Of Nature</option>
                                                    <option value="190">Classics</option>
                                                    <option value="191">Paw Patrol</option>
                                                    <option value="192">Skinny Tan</option>
                                                    <option value="193">Motions</option>
                                                    <option value="194">Kuza</option>
                                                    <option value="195">Technic</option>
                                                    <option value="196">Himalaya</option>
                                                    <option value="197">Cathy Choo</option>
                                                    <option value="198">Radiance Cosmetics</option>
                                                    <option value="199">Pretty Skin</option>
                                                    <option value="200">Leaves Natural</option>
                                                    <option value="201">Laneige</option>
                                                    <option value="202">Sala-C</option>
                                                    <option value="203">Aussie</option>
                                                    <option value="204">LA Luxe</option>
                                                    <option value="205">BaraBoni</option>
                                                    <option value="206">Cleene</option>
                                                    <option value="207">Clairol</option>
                                                    <option value="208">Sunny Isle</option>
                                                    <option value="209">Natures Aid</option>
                                                    <option value="210">Schwarzkopf</option>
                                                    <option value="211">Equate Beauty</option>
                                                    <option value="212">Morny Natural</option>
                                                    <option value="213">Burts Bees</option>
                                                    <option value="214">Brush Works</option>
                                                    <option value="215">Morphe</option>
                                                    <option value="216">Chique</option>
                                                    <option value="217">Royal Cosmetic</option>
                                                    <option value="218">J.Cat</option>
                                                    <option value="219">NYC</option>
                                                    <option value="220">Max Factor</option>
                                                    <option value="221">MUA</option>
                                                    <option value="222">Bourjois</option>
                                                    <option value="223">Always</option>
                                                    <option value="224">Quest</option>
                                                    <option value="225">Bodyform</option>
                                                    <option value="226">Pretty</option>
                                                    <option value="227">Tampax</option>
                                                    <option value="228">Invogue</option>
                                                    <option value="229">Carefree</option>
                                                    <option value="230">4K Plus</option>
                                                    <option value="231">Just For Men</option>
                                                    <option value="232">Athena</option>
                                                    <option value="233">Hada Labo</option>
                                                    <option value="234">Lux</option>
                                                    <option value="235">Nip+Fab</option>
                                                    <option value="236">GROW GORGEOUS</option>
                                                    <option value="237">HUDA BEAUTY</option>
                                                    <option value="238">Charlotte Tilbury</option>
                                                    <option value="239">Osiris Avise</option>
                                                    <option value="240">Glow Recipe</option>
                                                    <option value="241">Just4 Mums</option>
                                                    <option value="242">Wellaflex</option>
                                                    <option value="243">Elf</option>
                                                    <option value="244">SO..?</option>
                                                    <option value="245">Bragg</option>
                                                    <option value="246">Kerastase</option>
                                                    <option value="247">Melasma-X</option>
                                                    <option value="248">Dr. Meladoctor</option>
                                                    <option value="249">Fluorodine</option>
                                                    <option value="250">Triple Lanolin</option>
                                                    <option value="251">3W Clinic</option>
                                                    <option value="252">Dermasil</option>
                                                    <option value="253">Lynx</option>
                                                    <option value="254">Epsom Salt</option>
                                                    <option value="255">Nano White</option>
                                                    <option value="256">Pierre Cardin</option>
                                                    <option value="257">Dunhill</option>
                                                    <option value="258">Hermes</option>
                                                    <option value="259">Invictus</option>
                                                    <option value="260">Jaguar</option>
                                                    <option value="261">Azzaro</option>
                                                    <option value="262">Bath &amp; Body Works</option>
                                                    <option value="263">Police</option>
                                                    <option value="264">Mirada</option>
                                                    <option value="265">Burberry</option>
                                                    <option value="266">Bayer</option>
                                                    <option value="267">Nourkrin</option>
                                                    <option value="268">Cyclax</option>
                                                    <option value="269">Move Free</option>
                                                    <option value="270">Spring Valley</option>
                                                    <option value="271">Jo Malone London</option>
                                                    <option value="272">Pampers</option>
                                                    <option value="273">Britney Spears</option>
                                                    <option value="274">Beyonce</option>
                                                    <option value="275">VO5</option>
                                                    <option value="276">Jordan</option>
                                                    <option value="277">Paco Rabanne</option>
                                                    <option value="278">Nature's Bounty</option>
                                                    <option value="280">AXE</option>
                                                    <option value="281">Odomos</option>
                                                    <option value="282">Natural Origin</option>
                                                    <option value="283">GEOFFREY BEENE</option>
                                                    <option value="284">Dabur</option>
                                                    <option value="285">Bigen</option>
                                                    <option value="286">Epaderm</option>
                                                    <option value="287">Ferrari</option>
                                                    <option value="288">Fresh Breath</option>
                                                    <option value="289">Prestige</option>
                                                    <option value="290">Katie Price</option>
                                                    <option value="291">Hit The Spot</option>
                                                    <option value="292">Avon</option>
                                                    <option value="293">Missguided</option>
                                                    <option value="294">Fine Perfumery</option>
                                                    <option value="295">Tarte</option>
                                                    <option value="296">Lamborghini</option>
                                                    <option value="297">Too Faced</option>
                                                    <option value="299">Skin Republic</option>
                                                    <option value="300">Laurelle</option>
                                                    <option value="301">Cacharel</option>
                                                    <option value="302">Jeanne Arthes</option>
                                                    <option value="303">Bvlgari</option>
                                                    <option value="304">David Beckham</option>
                                                    <option value="305">COLOR WOW</option>
                                                    <option value="306">BBNY</option>
                                                    <option value="307">Dermot O'Leary</option>
                                                    <option value="308">Celine Dion</option>
                                                    <option value="309">Real Techniquies</option>
                                                    <option value="310">Storm</option>
                                                    <option value="311">Holland &amp; Barrett</option>
                                                    <option value="312">La Roche Posay</option>
                                                    <option value="313">Estee Lauder</option>
                                                    <option value="314">Musk Rouge</option>
                                                    <option value="315">Nina Ricci</option>
                                                    <option value="317">Versace</option>
                                                    <option value="318">Hollister</option>
                                                    <option value="319">Davidoff</option>
                                                    <option value="321">4711</option>
                                                    <option value="322">Agent Provocateur</option>
                                                    <option value="323">Guess</option>
                                                    <option value="324">Emma Hardie</option>
                                                    <option value="325">The Solution</option>
                                                    <option value="326">T-Zone</option>
                                                    <option value="327">Lancome</option>
                                                    <option value="328">Olaplex</option>
                                                    <option value="329">Ramer</option>
                                                    <option value="330">Seven Seas</option>
                                                    <option value="333">The Hair Boss</option>
                                                    <option value="334">test</option>
                                                    <option value="335">Beaute</option>
                                                    <option value="336">Valencia Gio</option>
                                                    <option value="337">Revitale</option>
                                                    <option value="338">Clear</option>
                                                    <option value="339">Old Spice</option>
                                                    <option value="340">Lotus</option>
                                                    <option value="341">Finesse</option>
                                                    <option value="342">Botanics</option>
                                                    <option value="343">Mama Earth</option>
                                                    <option value="344">Urban Decay</option>
                                                    <option value="345">JOOP</option>
                                                    <option value="346">JIMMY CHOO</option>
                                                    <option value="347">PERFECT 10</option>
                                                    <option value="348">Polo</option>
                                                    <option value="349">Artiscent</option>
                                                    <option value="350">Fadeout</option>
                                                    <option value="351">Hawallan Tropic</option>
                                                    <option value="352">Original</option>
                                                    <option value="353">TEOX</option>
                                                    <option value="354">Origins</option>
                                                    <option value="355">nspa</option>
                                                    <option value="356">Carbon Theory</option>
                                                    <option value="357">Fingrs</option>
                                                    <option value="358">CUREL</option>
                                                    <option value="359">BECCA</option>
                                                    <option value="360">iWhite</option>
                                                    <option value="361">Miss &amp; Mrs</option>
                                                    <option value="362">MR Jamie Stevens</option>
                                                    <option value="363">Neogen</option>
                                                    <option value="364">Your Good Skin</option>
                                                    <option value="365">Voost</option>
                                                    <option value="366">NARS</option>
                                                    <option value="368">Eyelene</option>
                                                    <option value="369">Grace Cole</option>
                                                    <option value="370">Etos</option>
                                                    <option value="371">Issey Miyake</option>
                                                    <option value="372">DKNY</option>
                                                    <option value="373">Prada Candy</option>
                                                    <option value="374">Oral-B</option>
                                                    <option value="375">Liz Earle</option>
                                                    <option value="376">Lifeplan</option>
                                                    <option value="377">Paulas Choice</option>
                                                    <option value="378">Avene</option>
                                                    <option value="379">Denivit</option>
                                                    <option value="380">Anastasia</option>
                                                    <option value="381">Lee Stafford</option>
                                                    <option value="382">Daily Deffese</option>
                                                    <option value="383">Wilkinson Sword</option>
                                                    <option value="384">Theramed</option>
                                                    <option value="385">Underground</option>
                                                    <option value="386">Colour Vibe</option>
                                                    <option value="387">Biotique</option>
                                                    <option value="388">Kenneth Cole</option>
                                                    <option value="389">Calypso</option>
                                                    <option value="390">IT Cosmetics</option>
                                                    <option value="391">Dial</option>
                                                    <option value="392">Dettol</option>
                                                    <option value="393">Essence</option>
                                                    <option value="394">Skin Therapy</option>
                                                    <option value="395">Bespoke</option>
                                                    <option value="396">Benefit Cosmetics</option>
                                                    <option value="397">Rihanna</option>
                                                    <option value="398">Colour Me</option>
                                                    <option value="399">Roan Company</option>
                                                    <option value="400">Super Facialist</option>
                                                    <option value="401">Impulse</option>
                                                    <option value="402">Eco Style</option>
                                                    <option value="403">Youmei</option>
                                                    <option value="404">Yizhilian</option>
                                                    <option value="405">Fa</option>
                                                    <option value="406">Simply</option>
                                                    <option value="407">Maui</option>
                                                    <option value="408">Chap-Ice</option>
                                                    <option value="409">Revox</option>
                                                    <option value="410">REVUELE</option>
                                                    <option value="412">LAKME</option>
                                                    <option value="413">Cerruti 1881</option>
                                                    <option value="414">Bic</option>
                                                    <option value="415">ZEN</option>
                                                    <option value="416">EOS</option>
                                                    <option value="417">Jean Paul Gaultter</option>
                                                    <option value="418">Happy Bath</option>
                                                    <option value="419">Live &amp; Love</option>
                                                    <option value="420">NIZORAL</option>
                                                    <option value="421">Pure</option>
                                                    <option value="422">Sleek MakeUP</option>
                                                    <option value="423">Reach</option>
                                                    <option value="424">Vitabiotics</option>
                                                    <option value="425">Bamboo</option>
                                                    <option value="426">Zogva</option>
                                                    <option value="427">Maange</option>
                                                    <option value="428">Enchanteur</option>
                                                    <option value="429">V Wash</option>
                                                    <option value="430">Cantu</option>
                                                    <option value="431">Natural Xtracts</option>
                                                    <option value="432">Le Couvent Des Minimes</option>
                                                    <option value="433">Kaminomoto</option>
                                                    <option value="434">Lebelage</option>
                                                    <option value="435">Z Queen</option>
                                                    <option value="436">Jeer</option>
                                                    <option value="437">Ivory Clean</option>
                                                    <option value="438">Matrix</option>
                                                    <option value="439">Mango &amp; Lime</option>
                                                    <option value="440">Umbrella</option>
                                                    <option value="441">Bliss</option>
                                                    <option value="442">Benefit</option>
                                                    <option value="443">Roberto Cavalli</option>
                                                    <option value="444">Cartier</option>
                                                    <option value="445">Swizzels</option>
                                                    <option value="446">Happy Naturals</option>
                                                    <option value="447">Purex</option>
                                                    <option value="448">Fenola</option>
                                                    <option value="449">Chanel</option>
                                                    <option value="450">Purito</option>
                                                    <option value="451">Nella</option>
                                                    <option value="452">Power Knight</option>
                                                    <option value="453">Level</option>
                                                    <option value="454">Kodomo</option>
                                                    <option value="455">Nail Scissors</option>
                                                    <option value="456">Mirror</option>
                                                    <option value="457">Omuda</option>
                                                    <option value="458">All Series</option>
                                                    <option value="459">Versed</option>
                                                    <option value="460">Dr. Palm</option>
                                                    <option value="461">Uber.Men</option>
                                                    <option value="462">P.Louise</option>
                                                    <option value="466">Lameila</option>
                                                    <option value="467">Yousha</option>
                                                    <option value="468">Breville</option>
                                                    <option value="469">Livon</option>
                                                    <option value="470">The Inkey List</option>
                                                    <option value="471">Yesto</option>
                                                    <option value="472">Sand &amp; Sky</option>
                                                    <option value="473">Marks &amp; Spencer Peach</option>
                                                    <option value="474">Nutraair</option>
                                                    <option value="475">The Luxury Bathing Company</option>
                                                    <option value="476">V&amp;G</option>
                                                    <option value="477">Tresadalya</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="category">Categories</label>
                                                <div class="select2-container select2-container-multi form-control input-tip select"
                                                    id="s2id_category" style="width:100%;" data-original-title="" title="">
                                                    <ul class="select2-choices">
                                                        <li class="select2-search-field"> <label for="s2id_autogen3"
                                                                class="select2-offscreen">Categories</label> <input
                                                                type="text" autocomplete="off" autocorrect="off"
                                                                autocapitalize="off" spellcheck="false"
                                                                class="select2-input select2-default" id="s2id_autogen3"
                                                                placeholder="" style="width: 110%;"> </li>
                                                    </ul>
                                                    <div class="select2-drop select2-drop-multi select2-display-none">
                                                        <ul class="select2-results">
                                                            <li class="select2-no-results">No matches found</li>
                                                        </ul>
                                                    </div>
                                                </div><select name="category[]" id="category"
                                                    class="form-control input-tip select" data-placeholder="Select Category"
                                                    style="width: 100%; display: none;" multiple="" tabindex="-1"
                                                    data-original-title="" title="">
                                                    <option value="167">Baby Care</option>
                                                    <option value="173">Beauty Care</option>
                                                    <option value="170">Body Care</option>
                                                    <option value="176">Dental Care</option>
                                                    <option value="171">Eye Care</option>
                                                    <option value="172">Face Care</option>
                                                    <option value="178">Female Hygiene</option>
                                                    <option value="133">Food Supplement</option>
                                                    <option value="177">Food's</option>
                                                    <option value="136">Gift Set</option>
                                                    <option value="168">Hair Care</option>
                                                    <option value="191">Hand Care</option>
                                                    <option value="197">Home &amp; Lifestyle</option>
                                                    <option value="175">Lip's</option>
                                                    <option value="174">Men's</option>
                                                    <option value="179">Personal Care</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="count_stock" value="Submit" id="count_stock"
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <button type="button" class="btn btn-danger" id="reset">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
