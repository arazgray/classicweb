$(document).ready(function() {
    
    $(document).tooltip();
	$('a').smoothScroll({speed: 450});
	

	
    //Getting First Menus Highlight
    postsGoTab(1);
    archiveGoTab(1);
    getMenusReady();
    
    //Set Bottombar Menus Height
    bottombarFix();
	
	//Set Contactform Placeholders
    setContactForm();
    
    //Set leave comment fields with user info
    commentCheckbox();
    setUserInfo();
	
	//Just hidden post comment default button, display new button is in comment.php
	$('#submit-hidden').hide();
	
	
	//get more interactive in post comment box
	setLeaveComment();
	
	//getting comment field content from storge
	$('#submit').click(function(){
		storgeUserInfo();
	});
	
$('#post-2').tooltip('disable');

	
});

//get more interactive in post comment box
function setLeaveComment()
{
	$('.comment-reply-link').click(function(){

		var commenterNameSelectorId="#" + $(this).closest('div').attr('id') + ' div span a';
		if (commenterNameSelectorId=="undefined")
		{
			commenterNameSelectorId="#" + $(this).closest('div').attr('id') + ' div span';
		}
	   $('.comment-respond textarea').html(
	   "@"+
	   $(commenterNameSelectorId).html()
	   +"، \r\n"
	   );
	   $('#submit-hidden').hide();
	});
	$('#cancel-comment-reply-link').click(function(){$('.comment-respond textarea').html("");$('#submit-hidden').hide();});
}

function getMenusReady(){
        $('.sidebar-menu-multitab-title > :first-child').css({
        'padding': '5px 8px 5px 8px',
        'background': '#fff',
        'border-top': '1px #d6d6d6 solid',
        'border-right': '1px #d6d6d6 solid',
        'border-left': '1px #d6d6d6 solid',
		'border-bottom': '2px #fff solid',
        'margin': '-1px 4px 0 0'
        });
}

function postsGoTab(x){
    var marginValue=x;
    if (marginValue === 1){
        marginValue = 15;
    }
    else if (marginValue === 2){
        marginValue = 0 - 245;
    }

    $('#posts-menu-content').css({
        'margin':'13px 15px 25px ' + marginValue + 'px',
        'height': window.getComputedStyle(document.getElementById("posts-menu-item-"+x),null).getPropertyValue("height")
    });
    
    
    
}
function archiveGoTab(x){
    var marginValue=x;
    if (marginValue === 1){
        marginValue = 15;
    }
    else if (marginValue === 2){
        marginValue = 0 - 245;
    }
    $('#archive-menu-content').css({
        'margin':'13px 15px 25px ' + marginValue + 'px',
        'height': window.getComputedStyle(document.getElementById("archive-menu-item-"+x),null).getPropertyValue("height")
    });
}

function postsHighlight(y){
         $('#posts-menu > .sidebar-menu-multitab-title > .sidebar-menu-multitab-title-item').css({
        'padding': '5px 8px 5px 8px',
        'background': '0',
        'border': '0',
        'margin': '0 5px 0 0'
        });
        $(y).css({
        'padding': '5px 8px 5px 8px',
        'background': '#fff',
        'border-top': '1px #d6d6d6 solid',
        'border-right': '1px #d6d6d6 solid',
        'border-left': '1px #d6d6d6 solid',
		'border-bottom': '2px #fff solid',
        'margin': '-1px 4px 0 0'
        });

}
function archiveHighlight(y){
         $('#archive-menu > .sidebar-menu-multitab-title > .sidebar-menu-multitab-title-item').css({
        'padding': '5px 8px 5px 8px',
        'background': '0',
        'border': '0',
        'margin': '0 5px 0 0'
        });
        $(y).css({
        'padding': '5px 8px 5px 8px',
        'background': '#fff',
        'border-top': '1px #d6d6d6 solid',
        'border-right': '1px #d6d6d6 solid',
        'border-left': '1px #d6d6d6 solid',
		'border-bottom': '2px #fff solid',		
        'margin': '-1px 4px 0 0'
        });

}

function setCommentURL()
{
    $("#url").prop('value','http://');
}
function bottombarFix()
{
        $('#bottombar-menu-3').css('height', $('#bottombar-menu-2').height());
}
function commentCheckbox()
{

    if (document.getElementById('savecheckbox').checked)
    {document.getElementById('savecheckbox').checked=false}
    else
    {document.getElementById('savecheckbox').checked=true}
       
}
function refreshTwitter()
{
    degvalue=window.getComputedStyle(document.getElementById("refresh-twitter"),null).getPropertyValue("-webkit-transform");
    if (degvalue==="matrix(1, 0, 0, 1, 0, 0)")
    {$('#refresh-twitter').css({'transform':'rotate(180deg)'});}
    else if (degvalue==="matrix(-1, 0.00000000000000012246467991473532, -0.00000000000000012246467991473532, -1, 0, 0)")
    {$('#refresh-twitter').css({'transform':'rotate(360deg)'});}
    else if (degvalue==="matrix(1, -0.00000000000000024492935982947064, 0.00000000000000024492935982947064, 1, 0, 0)")
    {$('#refresh-twitter').css({'transform':'rotate(540deg)'});}
    else if (degvalue==="matrix(-1, 0.00000000000000036739403974420594, -0.00000000000000036739403974420594, -1, 0, 0)")
    {$('#refresh-twitter').css({'transform':'rotate(720deg)'});}
    else if (degvalue==="matrix(1, -0.0000000000000004898587196589413, 0.0000000000000004898587196589413, 1, 0, 0)")
    {$('#refresh-twitter').css({'transform':'rotate(0deg)'});}
    
//    0 matrix(1, 0, 0, 1, 0, 0)
//    180 matrix(-1, 0.00000000000000012246467991473532, -0.00000000000000012246467991473532, -1, 0, 0)
//    360 matrix(1, -0.00000000000000024492935982947064, 0.00000000000000024492935982947064, 1, 0, 0)
//    540 matrix(-1, 0.00000000000000036739403974420594, -0.00000000000000036739403974420594, -1, 0, 0)
//    720 matrix(1, -0.0000000000000004898587196589413, 0.0000000000000004898587196589413, 1, 0, 0)
    
}


// Set Sidebar on/off
var wideStyle=false;
function loadstyle()
{
    if (wideStyle===false)
        {
           var $ = document; // shortcut
           var cssId = 'style-wide';  // you could encode the css path itself to generate id..
           if (!$.getElementById(cssId))
           {
               var head  = $.getElementsByTagName('head')[0];
               var link  = $.createElement('link');
               link.id   = cssId;
               link.rel  = 'stylesheet';
               link.type = 'text/css';
               link.href = '/wp-content/themes/heshzad/style-wide.css';
               link.media = 'all';
               head.appendChild(link);
               
           } 
           wideStyle=true;
        }
    else if (wideStyle===true)
        {
           var $ = document; // shortcut
           var cssId = 'style';  // you could encode the css path itself to generate id..
           if (!$.getElementById(cssId))
           {
               var head  = $.getElementsByTagName('head')[0];
               var link  = $.createElement('link');
               link.id   = cssId;
               link.rel  = 'stylesheet';
               link.type = 'text/css';
               link.href = '/wp-content/themes/heshzad/style.css';
               link.media = 'all';
               head.appendChild(link);
               wideStyle=true;
           }  
           wideStyle=false;
        }
}


// Storge User Info
function storgeUserInfo(){
    if ($("#savecheckbox").is(':checked'))
    {
        localStorage.setItem("commentName",$("#author").val());
        localStorage.setItem("commentMail",$("#email").val());
        localStorage.setItem("commentUrl",$("#url").val());
    }
    else
        {
            localStorage.clear();
        }
}
//Set User Info 
function setUserInfo()
{
    $("#author").attr("value",localStorage.commentName);
    $("#email").attr("value",localStorage.commentMail);
    $("#url").attr("value",localStorage.commentUrl);
}


//Set Contactform Placeholders
function setContactForm()
{
	$('[name="your-name"]').attr("placeholder","نام شما");
	$('[name="your-email"]').attr("placeholder","ایمیل شما");
	$('[name="your-subject"]').attr("placeholder","موضوع پیام");
	$('[name="your-message"]').attr("placeholder","متن پیام شما");
}














