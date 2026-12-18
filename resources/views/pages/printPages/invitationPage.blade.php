@extends('layouts.layout')
@section("content")
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm 16mm;
        }

        .btn-contain,
        .print-hide-br {
            display: none !important;
        }

        .app-header,
        .left-sidebar {
            display: none !important;
        }

        .page-wrapper,
        .body-wrapper,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .container-fluid {
            font-size: 13.5px;
            line-height: 1.48;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            min-height: 270mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .inv-header-row {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 20px;
            padding: 0 2rem !important;
            margin-bottom: 10px !important;
        }

        .inv-header-titles {
            flex: 1;
            text-align: center;
        }

        .inv-title {
            font-size: 19px !important;
            font-weight: 700 !important;
            text-decoration: underline;
            text-align: center;
            margin-top: 0;
        }

        .inv-subtitle {
            font-size: 13.5px !important;
            font-weight: 700 !important;
            text-align: center;
            margin-top: 5px;
            margin-bottom: 0;
        }

        .container-fluid h4 {
            font-size: 16px !important;
            font-weight: 700 !important;
            margin-bottom: 6px !important;
        }

        .container-fluid h5 {
            font-size: 14px !important;
            font-weight: 700 !important;
            margin-bottom: 4px !important;
        }

        .container-fluid p {
            margin-bottom: 10px !important;
        }

        .container-fluid ol {
            margin-bottom: 10px !important;
        }

        .container-fluid ol li {
            margin-bottom: 3px !important;
        }

        .logo-class {
            width: 125px !important;
            height: 125px !important;
            object-fit: contain;
        }

        .qr-class {
            width: 125px !important;
            height: 125px !important;
        }

        .logostrip-class {
            width: 92% !important;
            max-height: 130px !important;
            height: auto !important;
            object-fit: contain;
            margin: 14px auto 0 auto !important;
            display: block;
        }

        .contact-row {
            padding: 0 1.2rem !important;
            margin-top: 14px !important;
        }

        .contact-row ol {
            padding-left: 0 !important;
            margin-bottom: 0 !important;
            list-style: none;
        }
    }

    .container-mine {
        display: flex;
        justify-content: space-around;
        text-align: center;
        margin: 20px 0px;
    }
</style>
@php
if (!isset($guest)) {
$guest = \App\Models\Delegate::where('delegates_uid', $delegation->delegationhead)->first();
}

if(!isset($renderRank)){
$renderRank=\App\Models\Rank::where('ranks_uid',$guest->rank)->first();
}
@endphp
{{-- <div class="modal fade" id="emailAddressModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Send Invitation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formForEmail"
                    onsubmit='submitFunction(event,`{{route("request.emailInvitationSpecificEmail",["id"=>$id])}}`);'>
@csrf
<div class="mb-3">
    <label for="recipient" class="col-form-label">Recipient:</label>
    <input type="email" class="form-control" id="recipient" name="recipient" required>
</div>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<button type="submit" id="sendEmailBtn" class="btn btn-primary">Send message</button>
</form>
</div>
<div class="modal-footer">
</div>
</div>
</div>
</div> --}}
<span id="alert-comp"></span>
<div class="container-fluid">
    <div class="row btn-contain container">
        <div class="d-flex justify-content-center gap-2">
            <button class="btn btn-outline-primary" onclick="window.print()">Print this Invitation</button>
            {{-- <button class="btn btn-outline-secondary" data-bs-toggle="modal"
                data-bs-target="#emailAddressModal">Send
                this Invitation</button> --}}
            @if($delegation->email_address)
            <form onsubmit='submitFunction(event,`{{route("request.emailInvitationSpecificEmail",["id"=>$id])}}`);'>
                <button type="submit" id="sendEmailBtn" class="btn btn-outline-secondary">Send
                    this Invitation</button>
            </form>
            @endif
        </div>
    </div>
    <br />
    <div class="row btn-contain container-fluid">
        <div class="col-12">
            <h5>
                Respected Defence attache,
            </h5>
            <p>
                Please forward this invitation for PIMEC 27 to
                <span style="font-size:18px; font-weight:bolder">Honorable
                    @if($guest)
                    @if($renderRank)
                    {{$renderRank->ranks_name}}
                    @endif
                    {{$guest->first_Name}} {{$guest->last_Name}}
                    @endif
                </span>
                <br />
                Our helpline number is ,(
                    <a href="tel:+923268050301">+92 326 8050301</a>, 
                    <a href="tel:+923268050302">+92 326 8050302</a>, 
                    <a href="mailto:pimeccoordination2025@gmail.com">pimeccoordination2025@gmail.com</a>
                    ).
                <br />
                Invitation email to delegate is given below:
            </p>
        </div>
    </div>
    <br class="print-hide-br" />
    <br class="print-hide-br" />
    <div class="container-first-intro-child inv-header-row" style="display: flex; align-items: center; gap: 20px; padding: 0 2rem; margin-bottom: 14px;">
        <div>
            <img src="{{asset('images/icons/pimec-2027.png')}}" width="125px" height="125px" class="logo-class"
                alt="Partners LOGO" />
        </div>
        <div class="inv-header-titles" style="flex: 1; text-align: center;">
            <div class="inv-title" style="font-weight: 700; text-decoration:underline; font-size: 19px; text-align:center;">
                ONLINE REGISTRATION OF OFFICIAL DELEGATION
            </div>
            <div class="inv-subtitle" style="font-weight: 700; font-size: 14px; text-align:center; margin-top: 5px;">
                PIMEC 2027 | 15–18 November 2027 | Karachi Expo Centre, Pakistan
            </div>
        </div>
    </div>
    <div class="row container-first-child">
        <div class="col-md-12 parent-print-program d-print-inline">
            <div>
                <h4 class="text-capitalize" style="font-weight: 600; padding-left:2rem">Honourable
                    @if($guest)
                    @if($renderRank)
                    {{$renderRank->ranks_name}}
                    @endif
                    {{$guest->first_Name}} {{$guest->last_Name}}@if(!empty($guest->designation)), {{$guest->designation}}@endif
                    @endif
                </h4>
                <h5 class="text-capitalize" style="font-weight: 600; padding-left:2rem">
                    Country : {{$delegation->country}}
                </h5>
                <h5 class="text-capitalize" style="font-weight: 600; padding-left:2rem">
                    Invited By : {{$delegate->invitedByDesignation->vips_designation}}
                </h5>
                <p style="padding-left:2rem; margin-top: 10px;">
                    <strong>We are pleased to welcome you to the 3rd Pakistan International Maritime Expo &amp; Conference (PIMEC 2027).</strong>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-left: 2rem; padding-right: 2rem;">
                    <div style="flex: 1; padding-right: 15px;">
                        <p style="margin-bottom: 6px;">
                            <strong>To confirm your delegation participation, please create your account on the PIMEC Online Delegation Management System using the following details:</strong>
                        </p>
                        <p style="margin-bottom: 4px;">
                            <strong>Registration Portal:</strong> <a href="http://delegation.pimec.gov.pk/" target="_blank">www.delegation.pimec.gov.pk</a>
                        </p>
                        <p style="margin-bottom: 6px;">
                            <strong>Unique Activation Code:</strong> <b>{{$delegation->delegationCode}}</b>
                        </p>
                    </div>
                    <div style="text-align: center;">
                        <img src="{{asset('images/icons/delegation_qr.png')}}" width="95px" height="95px" class="qr-class" alt="QR Code" />
                    </div>
                </div>
        <p style="padding-left:2rem; margin-top: 6px;">
            The system facilitates delegation registration and coordination of the following services, as applicable:
        </p>
        <div style="padding-left:2rem;">
            <ol>
                <li>Visa documentation as per Government of Pakistan policy.</li>
                <li>Arrival/departure arrangements.</li>
                <li>Accommodation, local transportation / hospitality coordination for venue and official visits.</li>
                <li>Liaison, interpretation and scheduling of official meetings.</li>
                <li>Registration for PIMEC activities and issuance of e-badges.</li>
            </ol>
        </div>
        <p style="padding-left:2rem;">
            Please complete your registration through the portal to enable timely processing of the applicable arrangements.
        </p>
    </div>
</div>
</div>
{{-- <div class="row container-first-child">
        <div class="col-md-12 parent-print-program d-flex flex-row">
            <div>
                <p style="line-height: 14px; margin-bottom:0px;">Regards<br />Team PIMEC</p>
                <!-- <p></p> -->
            </div>
        </div>
    </div> --}}
<div class="row">
    <div class="col-md-12">
        <br class="print-hide-br" />
        <div class="contact-row" style="display: flex; justify-content:space-between; padding: 0 2rem;">
            <div>
                <ol>
                    <li class="list-group-item" style="text-decoration:underline; font-weight:900;">
                        Contact Information:
                    </li>
                    <li class="list-group-item">
                        PIMEC Secretariat Islamabad
                    </li>
                    <li class="list-group-item">
                        Address : Sector E-9, Naval Headquarters, Islamabad - Pakistan
                        <br />
                        Phone : +92 51-20065120
                        <br />
                        Email: <a href="mailto:pimec@paknavy.gov.pk">pimec@paknavy.gov.pk</a>
                        <br />
                        URL: <a href="www.paknavy.gov.pk" target="_blank">www.paknavy.gov.pk</a>
                    </li>
                </ol>
            </div>
            <div>
                <ol>
                    <li class="list-group-item" style="text-decoration:underline; font-weight:900;">
                        Contact Information:
                    </li>
                    <li class="list-group-item">
                        PIMEC Field Office
                    </li>
                    <li class="list-group-item">
                        Address : 9 Liaquat barracks HQs, COMKAR
                        <br />
                        Phone : +92 21-48502801-2
                        <br />
                        Cell : +92 326-8050300-4
                        <br />
                        <span style="white-space: nowrap;">Email: <a href="mailto:pimeccoordination2027@gmail.com">pimeccoordination2027@gmail.com</a></span>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row d-flex justify-content-center" style="margin-top: 8px;">
    <img src="{{asset('images/icons/pimec-2027-logostrip.png')}}" class="logostrip-class" style="width:72%; height:auto;"
        alt="Partners LOGO" />
</div>
<br class="print-hide-br" />

</div>
@php
    $invFullName = $guest ? trim(($guest->first_Name ?? '') . ' ' . ($guest->last_Name ?? '')) : '';
    $invRank = $renderRank ? trim($renderRank->ranks_name ?? '') : '';
    $invCountry = trim($delegation->country ?? '');
    $invInvitedBy = ($delegate && $delegate->invitedByDesignation) ? trim($delegate->invitedByDesignation->vips_designation ?? '') : '';
    $invParts = array_filter([$invFullName, $invRank, $invCountry, $invInvitedBy], fn($v) => $v !== '');
    $invFileTitle = preg_replace('/[\\\\\/:*?"<>|]+/', '_', implode('-', $invParts));
@endphp
<script>
    document.title = @json($invFileTitle ?: 'DHS');

    function submitFunction(e, route) {
        e.preventDefault();

        const submitBtn = document.getElementById('sendEmailBtn');
        submitBtn.disabled = true; // Disable button

        const formData = new FormData(e.target);
        const formValues = {};

        formData.forEach((value, key) => {
            if (formValues[key]) {
                if (Array.isArray(formValues[key])) {
                    formValues[key].push(value);
                } else {
                    formValues[key] = [formValues[key], value];
                }
            } else {
                formValues[key] = value;
            }
        });

        axios.post(route, formValues).then(response => {

            // Show alert
            document.getElementById('alert-comp').innerHTML = `
                <div class="alert alert-${response.data.success ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
                    <strong>${response.data.message}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;

            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('emailAddressModal'));
            modal.hide();

            // Reset form
            e.target.reset();

        }).catch(error => {
            console.error(error);
        }).finally(() => {
            // Re-enable button after request finishes
            submitBtn.disabled = false;
        });
    }
</script>
@endsection