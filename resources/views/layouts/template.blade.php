<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GST Invoice Template</title>
<style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background: #f5f5f5; margin: 0; padding: 20px; display: flex; justify-content: center; }
    p{
        margin:0 0 0 15px;
    }
    h1{
        text-align: center;
        margin: 5px 0 15px;
    }
    .main-wrapper {
        border: 2px solid #ffffff;
        background: white;
        width: 90%;
        max-width: 950px;
        padding: 25px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }

    .wrap { border: 1px solid #000000;}

    table { width: 100%; border-collapse: separate;  border-spacing: 0; }
    th, td { padding: 3px 7px; font-size: 14px; vertical-align: top;}
    th { background: #f0f0f0; font-weight: normal; }
    td { font-weight: bold; }

    /* Header Table */
    .header-table td { font-size: 14px; }
    .header-table .qr { text-align: center; width: 150px; }
    .header-table img { width: 120px; height: 100px; border: 1px solid #ccc; }

    /* Section 2 (Seller/Buyer info) */
    .section-2 { display: flex; flex-wrap: wrap; align-items: stretch; border: 1px solid black;}
    .section-5 { display: flex; flex-wrap: wrap; align-items: stretch; }
    .section-2 .left, .section-2 .right { flex: 1; min-width: 300px;}
    .section-2 .left { display: flex; flex-direction: column;}
    .info-block { border: 1px solid #000000; padding: 1px; background: #fafafa;}
    .info-block h4 { margin: 0 5px; text-transform: uppercase; font-size: 15px; text-decoration: underline; }
    .info-block p { margin: 3px 5px; line-height: 1.4;}

    .section-2 .right table {width: 100%; overflow: hidden; }
    .section-2 .right th, .section-2 .right td { padding: 6px 10px; text-align: left; font-size: 13px; border:1px solid black;}
    .section-2 .right td { font-weight: bold; }
    .bottom-cell {margin-top: 3px; padding: 8px; font-size: 14px; background: #f7f7f7; }

    /* Items Table */
    .items-table table { border-collapse: separate;  border-spacing: 0; width: 100%;}
    .items-table th, .items-table td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px; }
    .items-table th { background: #f3f3f3; font-weight: 600; }
    .items-table td:nth-child(2) { text-align: left; }
    .items-table tbody tr:nth-child(even) { background: #fafafa; }
    .items-table td strong br { line-height: 1.6; }

    /* Tax Table */
    .tax-table table { width: 100%; border-collapse: separate;  border-spacing: 0; margin-top: 5px; }
    .tax-table th, .tax-table td { border: 1px solid #000; padding: 8px; text-align: center; }
    .tax-table th { background: #f3f3f3; font-weight: 600; }
    .tax-table td { font-weight: bold; }

    /* Section 5: Declaration & Sign */
    .section-5 { margin-top: 15px; gap: 20px; }
    .section-5 .dec, .section-5 .sign { flex: 1; }
    .section-5 .dec { text-align: start; font-size: 14px; }
    .section-5 .sign { text-align: center; font-size: 14px; border:1px solid black;}
    .section-5 .sign .sign-p{ margin: 0 5px 45px 0;}
    .section-5 .sign p{ text-align: end; font-size: 14px; margin:0 5px 0 0; padding: 0;}
    
    /* Footer */
    .footer { margin-top: 3px; text-align: center; font-size: 13px; color: #555; }

    @media print {
        body { background: none; }
        .main-wrapper { box-shadow: none; border: 1px solid #000; }
        .section-2, .section-5 { flex-wrap: nowrap; }
    }
</style>
</head>
<body>
<div class="main-wrapper">
        <!-- Header -->
        <h1>GST INVOICE</h1>
        <div class="box">
            <table class="header-table">
                <tr>
                    <td>IRN</td>
                    <td>: a5c12dca80e7433217ba4013750f2046f229a5c12dca80e7433217ba4013750f2046f229</td>
                    <td class="qr" rowspan="3">
                        <img src="{{ asset('imgs/qr.png') }}" alt="QR Code">
                    </td>
                </tr>
                <tr>
                    <td>Ack No</td>
                    <td>: 123456789098765</td>
                </tr>
                <tr>
                    <td>Ack Date</td>
                    <td>: 7-Oct-25</td>
                </tr>
            </table>
        </div>
    <div class="wrap">
        <!-- Seller/Buyer Info -->
        <div class="box section-2">
            <div class="left">
                <div class="info-block">
                    <p><strong>KTMS Engineering PVT LTD</strong></p>
                    <p>SHOP NO 748 OLD LAJPAT RAJ MARKET</p>
                    <p>DELHI - 110066</p>
                    <p>GSTIN/UIN: 038HKUFKIFNBEI8R4F</p>
                    <p>STATE Name: DELHI, CODE: 07</p>
                    <p>CIN: U4357945HF9HF44384</p>
                    <p>CONTACT: 9374575958</p>
                    <p>E-MAIL: sales@gmail.com</p>
                </div>
                <div class="info-block">
                    <h4>Consignee (Ship To)</h4>
                    <p>ABC Enterprises</p>
                    <p>Shop No 45, Industrial Area</p>
                    <p>DELHI - 110067</p>
                    <p>GSTIN: 07ABCDE1234FZ1</p>
                </div>
                <div class="info-block">
                    <h4>Buyer (Bill To)</h4>
                    <p>XYZ Trading Co.</p>
                    <p>Plot No 78, Sector 12</p>
                    <p>Gurgaon - 122001</p>
                    <p>GSTIN: 06XYZ7890H1Z3</p>
                </div>
            </div>
            <div class="right">
                <table>
                    <tr><th>Invoice No.</th><th>Dated</th></tr>
                    <tr><td>GST/5478/SH-8943</td><td>7-Mar-25</td></tr>
                    <tr><th>Delivery Note</th><th>Mode/Terms of Payment</th></tr>
                    <tr><td>DN-2345</td><td>Online / 30 Days</td></tr>
                    <tr><th>Reference No. & Date</th><th>Other References</th></tr>
                    <tr><td>REF-784 / 06-Mar-25</td><td>PO-99876</td></tr>
                    <tr><th>Buyer's Order No.</th><th>Dated</th></tr>
                    <tr><td>ORD-5566</td><td>03-Mar-25</td></tr>
                    <tr><th>Dispatch Doc No.</th><th>Delivery Note Date</th></tr>
                    <tr><td>DOC-4455</td><td>06-Mar-25</td></tr>
                    <tr><th>Dispatched through</th><th>Destination</th></tr>
                    <tr><td>BlueDart</td><td>Mumbai</td></tr>
                </table>
                <div class="bottom-cell">
                    <strong>Terms of Delivery:</strong> <br>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nam obcaecati ut perspiciatis illum culpa veniam, porro sed, quae iure enim amet aut dicta.
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="box items-table">
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Description of Goods</th>
                        <th>HSN/SAC</th>
                        <th>Quantity</th>
                        <th>Rate <br>(Incl. of Tax)</th>
                        <th>Rate</th>
                        <th>Per</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td rowspan="2">1</td>
                        <td>Solid Digital IT Box Pro</td>
                        <td rowspan="2">7655376</td>
                        <td rowspan="2">5 Pcs</td>
                        <td rowspan="2">7463.00</td>
                        <td rowspan="2">7100.00</td>
                        <td rowspan="2">Pcs</td>
                        <td>37,315.00</td>
                    </tr>
                    <tr>
                        <td><strong>CGST @ 9%<br>SGST @ 9%</strong>
                        <td>3,358.35<br>3,358.35</td>
                    </tr>
                    <tr>
                        <td rowspan="2">2</td>
                        <td>Wireless Mouse</td>
                        <td rowspan="2">8734567</td>
                        <td rowspan="2">10 Pcs</td>
                        <td rowspan="2">800.00</td>
                        <td rowspan="2">750.00</td>
                        <td rowspan="2">Pcs</td>
                        <td>7,500.00</td>
                    </tr>
                    <tr>
                        <td><strong>CGST @ 9%<br>SGST @ 9%</strong>
                        <td>675.00<br>675.00</td>
                    </tr>
                    <tr>
                        <td></td><td>Total</td><td></td>
                        <td>15 Pcs</td><td></td><td></td><td></td>
                        <td>52,881.70</td>
                    </tr>
                </tbody>
            </table>
            <p>Amount Chargeable (in Words):<strong><br>INR Fifty-Two Thousand Eight Hundred Eighty-One and Paise Seventy Only</strong></p>
        </div>

        <!-- Tax Summary Table -->
        <div class="box tax-table">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">HSN/SAC</th>
                        <th rowspan="2">Taxable Value</th>
                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST/UTGST</th>
                        <th rowspan="2">Total Tax Amount</th>
                    </tr>
                    <tr>
                        <th>Rate</th><th>Amount</th><th>Rate</th><th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>85176960</td><td>6440.68</td><td>9%</td><td>579.66</td><td>9%</td><td>579.66</td><td>1159.32</td>
                    </tr>
                    <tr>
                        <td>85176960</td><td>6440.68</td><td>9%</td><td>579.66</td><td>9%</td><td>579.66</td><td>1159.32</td>
                    </tr>
                    <tr>
                        <td>Total</td><td>6440.68</td><td></td><td>579.66</td><td></td><td>579.66</td><td>1159.32</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Footer & Declaration -->
        <div class="box">
            <p>Tax Amount (in Words):<strong> INR Fifty-Two Thousand Eight Hundred Eighty-One and Paise Seventy Only</strong></p>
            <p>Remarks :    <br> GST/2425/SH-4201 CASH</p>
            <p>Company's PAN :     <strong>AASFJ8765G</strong></p>
            <div class="section-5">
                <div class="dec"> 
                    <p><strong>Declaration:</strong><br> We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</p>
                </div>
                <div class="sign">
                    <p class="sign-p">for KTMS ENGINEERING PVT LTD</p>
                    <p>Authorized Signatory</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        <p>SUBJECT TO DELHI JURISDICTION</p>
        <p>This is a Computer Generated Invoice</p>
    </div>
</div>
</body>
</html>
